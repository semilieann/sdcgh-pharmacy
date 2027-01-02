<?php

namespace App\Http\Controllers\Backend\Medicine;

use App\Exports\DemoMedicinesExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Requests\UpdateMedicineRequest;
use App\Http\Resources\MedicineResource;
use App\Imports\MedicinesImport;
use App\Models\BatchStock;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Medicine;
use App\Models\Unit;
use App\Trait\FileHandler;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class MedicineController extends Controller
{
    public $fileHandler;

    public function __construct(FileHandler $fileHandler)
    {
        $this->fileHandler = $fileHandler;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        abort_if(!auth()->user()->can('product_view'), 403);
        if ($request->ajax()) {
            $medicines = Medicine::with(['batchStocks', 'unit', 'brand'])->latest()->get();
            return DataTables::of($medicines)
                ->addIndexColumn()
                ->addColumn('checkbox', function($data) {
                    return '<input type="checkbox" class="row-checkbox" value="' . $data->id . '">';
                })
                ->addColumn('image', fn($data) => '<img src="' . uploadUrl($data->image) . '" loading="lazy" alt="' . $data->name . '" class="img-thumb img-fluid" onerror="this.onerror=null; this.src=\'' . asset('assets/images/no-image.png') . '\';" height="80" width="60" />')
                ->addColumn('name', fn($data) => $data->name)
                ->addColumn('generic_name', fn($data) => $data->generic_name ?? '-')
                ->addColumn('batch_number', function($data) {
                    if ($data->batchStocks->count() > 0) {
                        $batches = $data->batchStocks->pluck('batch_number')->implode(', ');
                        return '<span class="badge bg-info">' . $batches . '</span>';
                    }
                    return '<span class="text-muted">-</span>';
                })
                ->addColumn('expire_date', function($data) {
                    if ($data->batchStocks->count() > 0) {
                        $dates = $data->batchStocks->pluck('expire_date')->filter()->map(function($date) {
                            return $date->format('M d, Y');
                        })->implode(', ');
                        return $dates ?: '-';
                    }
                    return '-';
                })
                ->addColumn(
                    'price',
                    fn($data) => $data->discounted_price .
                        ($data->price > $data->discounted_price
                            ? '<br><del>' . $data->price . '</del>'
                            : '')
                )
                ->addColumn('quantity', fn($data) => $data->quantity)
                ->addColumn('unit', fn($data) => optional($data->unit)->short_name ?? '-')
                ->addColumn('status', fn($data) => $data->status
                    ? '<span class="badge bg-primary">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>')
                ->addColumn('action', function ($data) {
                    return '<div class="dropdown">
                    <button type="button" class="btn btn-sm bg-gradient-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" role="menu">
                      <a class="dropdown-item" href="'.route('backend.admin.medicines.edit', $data->id). '">
                    <i class="fas fa-edit"></i> Edit
                </a> 
                <a class="dropdown-item" href="'.route('backend.admin.medicines.batch-stocks.index', $data->id). '">
                    <i class="fas fa-boxes"></i> Batch Stocks
                </a>
                <div class="dropdown-divider"></div>
<form action="' . route('backend.admin.medicines.destroy', $data->id) . '" method="POST" style="display:inline;">
                   ' . csrf_field() . '
                    ' . method_field("DELETE") . '
<button type="submit" class="dropdown-item" onclick="return confirm(\'Are you sure ?\')"><i class="fas fa-trash"></i> Delete</button>
                  </form>
<div class="dropdown-divider"></div>
  <a class="dropdown-item" href="' . route('backend.admin.purchase.create', ['barcode' => $data->sku]) . '">
                <i class="fas fa-cart-plus"></i> Purchase
            </a>
                    </div>
                  </div>';
                })
                ->rawColumns(['checkbox', 'image', 'name', 'generic_name', 'batch_number', 'expire_date', 'price', 'quantity', 'status', 'action'])
                ->toJson();
        }
        if ($request->wantsJson()) {
            $request->validate([
                'search' => 'required|string|max:255',
            ]);

            // Initialize the query
            $medicines = Medicine::with('brand', 'unit');

            // Apply filters based on the search term
            $medicines = $medicines->where(function ($query) use ($request) {
                $query->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('sku', $request->search);
            });
            // Get the results
            $medicines = $medicines->get();
            // Return the results as a JSON response
            return MedicineResource::collection($medicines);
        }
        return view('backend.products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        abort_if(!auth()->user()->can('product_create'), 403);
        return $this->form(new Medicine(['status' => 1]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMedicineRequest $request)
    {

        abort_if(!auth()->user()->can('product_create'), 403);
        $validated = $request->validated();
        $medicine = Medicine::create($validated);
        if ($request->hasFile("medicine_image")) {
            $medicine->image = $this->fileHandler->fileUploadAndGetPath($request->file("medicine_image"), "/public/media/medicines");
            $medicine->save();
        }

        // Create batch stock record if batch_number is provided
        if (!empty($validated['batch_number'])) {
            BatchStock::create([
                'medicine_id' => $medicine->id,
                'batch_number' => $validated['batch_number'],
                'quantity' => $validated['quantity'] ?? 0,
                'expire_date' => $validated['expire_date'] ?? null,
                'status' => $validated['status'] ?? 1,
                'approval_status' => 1, // Approved by default when created directly
            ]);
        }

        return redirect()->route('backend.admin.medicines.index')->with('success', 'Medicine created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        abort_if(!auth()->user()->can('product_update'), 403);

        return $this->form(Medicine::with('batchStocks')->findOrFail($id));
    }

    /**
     * The form for a new or an existing medicine. The brand and the category that it already
     * has stay in the lists, even when they are inactive now.
     */
    private function form(Medicine $medicine)
    {
        return view('backend.products.form', [
            'medicine' => $medicine,
            'brands' => Brand::where('status', true)->orWhere('id', $medicine->brand_id)->orderBy('name')->pluck('name', 'id'),
            'categories' => Category::where('status', true)->orWhere('id', $medicine->category_id)->orderBy('name')->pluck('name', 'id'),
            'units' => Unit::orderBy('title')->get()->mapWithKeys(fn ($unit) => [$unit->id => "{$unit->title} ({$unit->short_name})"]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicineRequest $request, $id)
    {

        abort_if(!auth()->user()->can('product_update'), 403);
        $validated = $request->validated();
        $medicine = Medicine::findOrFail($id);
        $oldImage = $medicine->image;
        $medicine->update($validated);
        if ($request->hasFile("medicine_image")) {
            $medicine->image = $this->fileHandler->fileUploadAndGetPath($request->file("medicine_image"), "/public/media/medicines");
            $medicine->save();
            $this->fileHandler->secureUnlink($oldImage);
        }

        // Create or update batch stock record if batch_number is provided
        if (!empty($validated['batch_number'])) {
            // Check if a batch stock record already exists for this batch_number
            $batchStock = BatchStock::where('medicine_id', $medicine->id)
                ->where('batch_number', $validated['batch_number'])
                ->first();

            if ($batchStock) {
                // Update existing batch stock
                $batchStock->update([
                    'quantity' => $validated['quantity'] ?? 0,
                    'expire_date' => $validated['expire_date'] ?? null,
                    'status' => $validated['status'] ?? 1,
                ]);
            } else {
                // Create new batch stock record
                BatchStock::create([
                    'medicine_id' => $medicine->id,
                    'batch_number' => $validated['batch_number'],
                    'quantity' => $validated['quantity'] ?? 0,
                    'expire_date' => $validated['expire_date'] ?? null,
                    'status' => $validated['status'] ?? 1,
                    'approval_status' => 1, // Approved by default when created directly
                ]);
            }
        }

        return redirect()->route('backend.admin.medicines.index')->with('success', 'Medicine updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        abort_if(!auth()->user()->can('product_delete'), 403);
        $medicine = Medicine::findOrFail($id);
        if ($medicine->image != '') {
            $this->fileHandler->secureUnlink($medicine->image);
        }
        $medicine->delete();
        return redirect()->back()->with('success', 'Medicine Deleted Successfully');
    }

    public function bulkDelete(Request $request)
    {
        abort_if(!auth()->user()->can('product_delete'), 403);

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:medicines,id',
        ]);

        try {
            $medicines = Medicine::whereIn('id', $request->ids)->get();
            foreach ($medicines as $medicine) {
                if ($medicine->image != '') {
                    $this->fileHandler->secureUnlink($medicine->image);
                }
                $medicine->delete();
            }

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' medicine(s) deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting medicines: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function import(Request $request)
    {
        if ($request->query('download-demo')) {
            return Excel::download(new DemoMedicinesExport, 'demo_medicines.xlsx');
        }
        if ($request->isMethod('post') && $request->hasFile('file')) {
            Excel::import(new MedicinesImport, $request->file('file'));
            return redirect()->back()->with('success', 'Medicines imported successfully.');
        }
        return view('backend.products.import');
    }
}
