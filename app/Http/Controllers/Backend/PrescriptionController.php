<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Prescriber;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of all prescriptions
     */
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('prescription_view'), 403);

        if ($request->ajax()) {
            $prescriptions = Prescription::with(['customer', 'prescriber'])->latest()->get();
            return DataTables::of($prescriptions)
                ->addIndexColumn()
                ->addColumn('prescription_number', fn($data) => '<code>' . $data->prescription_number . '</code>')
                ->addColumn('customer', fn($data) => '<strong>' . $data->customer->name . '</strong><br><small>' . $data->customer->customer_type . '</small>')
                ->addColumn('prescriber', fn($data) => $data->prescriber->name . '<br><small>' . optional($data->prescriber)->clinic_name . '</small>')
                ->addColumn('issue_date', fn($data) => $data->issue_date->format('d M, Y'))
                ->addColumn('expiry_date', fn($data) => $data->expiry_date->format('d M, Y'))
                ->addColumn('refills', function($data) {
                    $remaining = $data->getRemainingRefills();
                    return $data->refills_used . ' / ' . $data->total_refills . 
                        ' <span class="badge bg-info">' . $remaining . ' left</span>';
                })
                ->addColumn('status', function($data) {
                    if ($data->status === 'active' && $data->expiry_date < today()) {
                        $badgeColor = 'warning';
                        $label = 'Expired';
                    } else {
                        $badgeColor = match($data->status) {
                            'active' => 'success',
                            'expired' => 'warning',
                            'completed' => 'secondary',
                            default => 'secondary'
                        };
                        $label = ucfirst($data->status);
                    }
                    return '<span class="badge bg-' . $badgeColor . '">' . $label . '</span>';
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group">
                    <button type="button" class="btn btn-sm bg-gradient-primary btn-flat">Action</button>
                    <button type="button" class="btn btn-sm bg-gradient-primary btn-flat dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu" role="menu">
                      <a class="dropdown-item" href="'.route('backend.admin.prescriptions.show', $data->id).'">
                        <i class="fas fa-eye"></i> View
                      </a>
                      <a class="dropdown-item" href="'.route('backend.admin.prescriptions.edit', $data->id).'">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <div class="dropdown-divider"></div>
                      <form action="' . route('backend.admin.prescriptions.destroy', $data->id) . '" method="POST" style="display:inline;">
                        ' . csrf_field() . '
                        ' . method_field("DELETE") . '
                        <button type="submit" class="dropdown-item" onclick="return confirm(\'Are you sure?\')">
                          <i class="fas fa-trash"></i> Delete
                        </button>
                      </form>
                    </div>
                  </div>';
                })
                ->rawColumns(['prescription_number', 'customer', 'prescriber', 'refills', 'status', 'action'])
                ->toJson();
        }

        return view('backend.prescriptions.index');
    }

    /**
     * Show the form for creating a new prescription
     */
    public function create()
    {
        abort_if(!auth()->user()->can('prescription_create'), 403);

        $customers = Customer::where('customer_type', '!=', 'retail')->get();
        $prescribers = Prescriber::active()->get();
        $medicines = Medicine::orderBy('name')->get(); // Get all medicines to debug

        return view('backend.prescriptions.create', compact('customers', 'prescribers', 'medicines'));
    }

    /**
     * Store a newly created prescription
     */
    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('prescription_create'), 403);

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

        try {
            $prescription = Prescription::create([
                'customer_id' => $validated['customer_id'],
                'prescriber_id' => $validated['prescriber_id'],
                'issue_date' => $validated['issue_date'],
                'expiry_date' => $validated['expiry_date'],
                'total_refills' => $validated['total_refills'],
                'diagnosis' => $validated['diagnosis'],
                'notes' => $validated['notes'] ?? null,
                'e_signature' => $validated['e_signature'] ?? null,
                'status' => 'active',
            ]);

            // Create prescription items
            foreach ($validated['items'] as $item) {
                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_id' => $item['medicine_id'],
                    'dosage' => $item['dosage'],
                    'frequency' => $item['frequency'] ?? null,
                    'quantity' => $item['quantity'],
                    'instructions' => $item['instructions'] ?? null,
                ]);
            }

            return redirect()->route('backend.admin.prescriptions.index')
                ->with('success', 'Prescription created successfully with number: ' . $prescription->prescription_number);
        } catch (\Exception $e) {
            return back()->withErrors('Error creating prescription: ' . $e->getMessage());
        }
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

        $prescription->load(['customer', 'prescriber', 'items']);
        $customers = Customer::where('customer_type', '!=', 'retail')->get();
        $prescribers = Prescriber::active()->get();
        $medicines = Medicine::where('requires_prescription', 1)->active()->get();

        return view('backend.prescriptions.edit-form', compact('prescription', 'customers', 'prescribers', 'medicines'));
    }

    /**
     * Update a prescription
     */
    public function update(Request $request, Prescription $prescription)
    {
        abort_if(!auth()->user()->can('prescription_update'), 403);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'prescriber_id' => 'required|exists:prescribers,id',
            'issue_date' => 'required|date',
            'expiry_date' => 'required|date|after:issue_date',
            'total_refills' => 'required|integer|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|integer|exists:medicines,id',
            'items.*.dosage' => 'required|string',
            'items.*.frequency' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.instructions' => 'nullable|string',
        ]);

        try {
            $prescription->update([
                'customer_id' => $validated['customer_id'],
                'prescriber_id' => $validated['prescriber_id'],
                'issue_date' => $validated['issue_date'],
                'expiry_date' => $validated['expiry_date'],
                'total_refills' => $validated['total_refills'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Delete old items and create new ones
            $prescription->items()->delete();
            foreach ($validated['items'] as $item) {
                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_id' => $item['medicine_id'],
                    'dosage' => $item['dosage'],
                    'frequency' => $item['frequency'] ?? null,
                    'quantity' => $item['quantity'],
                    'instructions' => $item['instructions'] ?? null,
                ]);
            }

            return redirect()->route('backend.admin.prescriptions.index')
                ->with('success', 'Prescription updated successfully');
        } catch (\Exception $e) {
            return back()->withErrors('Error updating prescription: ' . $e->getMessage());
        }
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
