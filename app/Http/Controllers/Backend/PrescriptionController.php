<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Prescription;
use App\Models\Prescriber;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of all prescriptions
     */
    public function index()
    {
        $user = auth()->user();
        abort_if(!$user->can('prescription_view'), 403);

        $prescriptions = Prescription::with(['customer', 'prescriber'])->latest()->get()->map(fn ($prescription) => [
            'customer' => $prescription->customer->name ?? 'N/A',
            'number' => $prescription->prescription_number,
            'prescriber' => $prescription->prescriber->name ?? 'N/A',
            'issued' => $prescription->issue_date->format('M d, Y'),
            'issued_sort' => $prescription->issue_date->timestamp,
            'until' => $prescription->expiry_date->format('M d, Y'),
            'until_sort' => $prescription->expiry_date->timestamp,
            'refills' => $prescription->total_refills ? "{$prescription->refills_used} of {$prescription->total_refills} used" : 'None',
            'status' => $prescription->status_label,
            'view' => route('backend.admin.prescriptions.show', $prescription->id),
            'edit' => $user->can('prescription_update') ? route('backend.admin.prescriptions.edit', $prescription->id) : null,
            'remove' => $user->can('prescription_delete') ? route('backend.admin.prescriptions.destroy', $prescription->id) : null,
        ]);

        return view('backend.prescriptions.index', compact('prescriptions'));
    }

    /**
     * Show the form for creating a new prescription
     */
    public function create()
    {
        abort_if(!auth()->user()->can('prescription_create'), 403);

        return $this->form(new Prescription(['issue_date' => today(), 'total_refills' => 0]));
    }

    /**
     * Store a newly created prescription
     */
    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('prescription_create'), 403);

        $prescription = $this->save($request, new Prescription(['status' => 'active']));

        return redirect()->route('backend.admin.prescriptions.index')
            ->with('success', 'Prescription created successfully with number: ' . $prescription->prescription_number);
    }

    /**
     * Show prescription details
     */
    public function show(Prescription $prescription)
    {
        abort_if(!auth()->user()->can('prescription_view'), 403);

        $prescription->load(['customer', 'prescriber', 'items.medicine']);
        return view('backend.prescriptions.show', compact('prescription'));
    }

    /**
     * Show the form for editing a prescription
     */
    public function edit(Prescription $prescription)
    {
        abort_if(!auth()->user()->can('prescription_update'), 403);

        return $this->form($prescription);
    }

    /**
     * Update a prescription
     */
    public function update(Request $request, Prescription $prescription)
    {
        abort_if(!auth()->user()->can('prescription_update'), 403);

        $this->save($request, $prescription);

        return redirect()->route('backend.admin.prescriptions.index')
            ->with('success', 'Prescription updated successfully');
    }

    /**
     * The form for a new or an existing prescription. The customer and the prescriber that it
     * already has stay in the lists, even when they can no longer be picked for a new one.
     */
    private function form(Prescription $prescription)
    {
        return view('backend.prescriptions.form', [
            'prescription' => $prescription,
            'customers' => Customer::where('customer_type', '!=', 'retail')
                ->orWhere('id', $prescription->customer_id)->orderBy('name')->get(),
            'prescribers' => Prescriber::where('status', 1)
                ->orWhere('id', $prescription->prescriber_id)->orderBy('name')->get(),
            'medicines' => Medicine::orderBy('name')->get(['id', 'name', 'sku']),
        ]);
    }

    private function save(Request $request, Prescription $prescription): Prescription
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'prescriber_id' => 'required|exists:prescribers,id',
            'issue_date' => 'required|date',
            'expiry_date' => 'required|date|after:issue_date',
            'total_refills' => 'required|integer|min:0',
            'diagnosis' => 'nullable|string',
            'notes' => 'nullable|string',
            'e_signature' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|integer|exists:medicines,id',
            'items.*.dosage' => 'required|string',
            'items.*.frequency' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.instructions' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($prescription, $validated) {
            $prescription->fill(Arr::except($validated, 'items'))->save();
            $prescription->items()->delete();
            $prescription->items()->createMany($validated['items']);

            return $prescription;
        });
    }

    /**
     * Delete a prescription
     */
    public function destroy(Prescription $prescription)
    {
        abort_if(!auth()->user()->can('prescription_delete'), 403);

        $prescription->delete();

        return redirect()->route('backend.admin.prescriptions.index')
            ->with('success', 'Prescription deleted successfully');
    }

    /**
     * Get prescriptions for a customer via API
     */
    public function getCustomerPrescriptions(Request $request, $customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $prescriptions = $customer->activePrescriptions()->with('items.medicine')->get();

        if ($request->wantsJson()) {
            return response()->json([
                'prescriptions' => $prescriptions,
            ]);
        }

        return $prescriptions;
    }

    /**
     * Use a refill for a prescription
     */
    public function useRefill(Prescription $prescription)
    {
        abort_if(!auth()->user()->can('prescription_dispense'), 403);

        if ($prescription->useRefill()) {
            return response()->json([
                'success' => true,
                'message' => 'Refill used successfully',
                'remaining_refills' => $prescription->getRemainingRefills(),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No refills remaining',
        ], 400);
    }

    /**
     * Export prescription as PDF
     */
    public function exportPdf(Prescription $prescription)
    {
        abort_if(!auth()->user()->can('prescription_view'), 403);

        $prescription->load(['customer', 'prescriber', 'items.medicine']);
        
        $pdf = Pdf::loadView('backend.prescriptions.pdf', compact('prescription'));
        
        return $pdf->stream('prescription-' . $prescription->prescription_number . '.pdf');
    }

    /**
     * Display daily prescriptions report grouped by prescriber and date
     */
    public function dailyList(Request $request)
    {
        abort_if(!auth()->user()->can('prescription_view'), 403);

        // Get filter parameters
        $prescriberFilter = $request->input('prescriber_id');
        $fromDate = $request->input('from_date') ? Carbon::parse($request->input('from_date'))->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $toDate = $request->input('to_date') ? Carbon::parse($request->input('to_date'))->endOfDay() : Carbon::now()->endOfDay();

        // Build base query
        $query = Prescription::with(['customer', 'prescriber', 'items.medicine'])
            ->whereBetween('issue_date', [$fromDate, $toDate]);

        // Apply prescriber filter if specified
        if ($prescriberFilter) {
            $query->where('prescriber_id', $prescriberFilter);
        }

        // Get all prescriptions ordered by date and prescriber
        $prescriptions = $query->orderBy('issue_date', 'desc')
            ->orderBy('prescriber_id', 'asc')
            ->get();

        // Group prescriptions by date, then by prescriber
        $prescriptionsByDate = $prescriptions->groupBy(function ($prescription) {
            return $prescription->issue_date->format('Y-m-d');
        })->map(function ($dateGroup) {
            // Group by prescriber name within each date
            return $dateGroup->groupBy(function ($prescription) {
                return $prescription->prescriber->name;
            });
        });

        // Get all prescribers for filter dropdown
        $prescribers = Prescriber::active()
            ->orderBy('name')
            ->get();

        // Calculate statistics
        $totalPrescriptions = $prescriptions->count();
        $activePrescriptions = $prescriptions->where('status', 'active')->count();
        $expiredPrescriptions = $prescriptions->where('status', 'expired')
            ->orWhere(function ($q) {
                $q->where('status', 'active')
                    ->where('expiry_date', '<', today());
            })->count();
        $uniquePrescriberCount = $prescriptions->unique('prescriber_id')->count();

        return view('backend.prescriptions.daily-list', compact(
            'prescriptionsByDate',
            'prescribers',
            'totalPrescriptions',
            'activePrescriptions',
            'expiredPrescriptions',
            'uniquePrescriberCount'
        ));
    }
}
