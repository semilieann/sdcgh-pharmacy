<?php

namespace App\Http\Controllers\Backend\Medicine;

use App\Enums\PurchaseStatus;
use App\Http\Controllers\Controller;
use App\Models\BatchStock;
use App\Models\Medicine;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        abort_if(!auth()->user()->can('purchase_view'), 403);
        if ($request->ajax()) {
            $purchases = Purchase::with(['supplier', 'items.medicine.brand'])->latest()->get();
            return DataTables::of($purchases)
                ->addIndexColumn()
                ->addColumn('checkbox', function($data) {
                    return '<input type="checkbox" class="row-checkbox" value="' . $data->id . '">';
                })
                ->addColumn('supplier_name', function($data) {
                    $names = $data->items->map(fn($item) => $item->medicine?->brand?->supplier_name)->filter()->unique()->implode(', ');
                    return $names ?: '-';
                })
                ->addColumn('vendor', fn($data) => $data->supplier?->name ?? '-')
                ->addColumn('invoice_number', fn($data) => $data->invoice_number ? '<code>' . $data->invoice_number . '</code>' : '<span class="text-muted">-</span>')
                ->addColumn('id', function ($data) {
                    return '#' . $data->id;
                })
                ->addColumn('batch_no', function ($data) {
                    if ($data->items->count() > 0) {
                        $batches = $data->items->pluck('batch_number')->filter()->unique()->implode(', ');
                        return !empty($batches) ? '<span class="badge bg-info">' . $batches . '</span>' : '<span class="text-muted">-</span>';
                    }
                    return '<span class="text-muted">-</span>';
                })
                ->addColumn('returned', function ($data) {
                    if ($data->items->count() > 0) {
                        $totalReturned = $data->items->sum('return_quantity');
                        return $totalReturned > 0 ? '<span class="badge bg-warning text-dark">' . $totalReturned . '</span>' : '<span class="text-muted">0</span>';
                    }
                    return '<span class="text-muted">0</span>';
                })
                ->addColumn('total', fn($data) => $data->grand_total)
                ->addColumn('created_at', fn($data) => \Carbon\Carbon::parse($data->date)->format('d M, Y')) // Using Carbon for formatting
                ->addColumn('status', function ($data) {
                    $badgeColor = $data->status->badgeColor();
                    $label = $data->status->label();
                    return '<span class="badge bg-' . $badgeColor . '">' . $label . '</span>';
                })
                ->addColumn('action', function ($data) {
                    $approveButton = '';
                    // Only show Approve button if status is NOT Delivered (and not Paid/Returned)
                    if ($data->status !== PurchaseStatus::DELIVERED && $data->status !== PurchaseStatus::PAID && $data->status !== PurchaseStatus::RETURNED) {
                        $approveButton = '<a class="dropdown-item" href="' . route('backend.admin.purchase.approval') . '?id=' . $data->id . '">
                          <i class="fas fa-check-circle"></i> Approve
                        </a>';
                    }

                    return '<div class="btn-group">
                    <button type="button" class="btn bg-gradient-primary btn-flat">Action</button>
                    <button type="button" class="btn bg-gradient-primary btn-flat dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu" role="menu">
                      ' . $approveButton . '
                      <a class="dropdown-item" href="' . route('backend.admin.purchase.edit', $data->id) . '">
                        <i class="fas fa-edit"></i> Edit
                      </a> 
                      <a class="dropdown-item" href="' . route('backend.admin.purchase.products', $data->id) . '">
                        <i class="fas fa-eye"></i> View
                      </a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-danger delete-purchase" href="#" data-purchase-id="' . $data->id . '" data-route="' . route('backend.admin.purchase.destroy', $data->id) . '">
                        <i class="fas fa-trash"></i> Delete
                      </a>
                    </div>
                  </div>';
                })
                ->rawColumns(['checkbox', 'supplier_name', 'vendor', 'invoice_number', 'id', 'batch_no', 'returned', 'total', 'created_at', 'status', 'action'])
                ->toJson();
        }


        return view('backend.purchase.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        abort_if(!auth()->user()->can('purchase_create'), 403);
        return view('backend.purchase.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        abort_if(!auth()->user()->can('purchase_create'), 403);
        if ($request->wantsJson()) {
            // Step 1: Validate the request data
            $validatedData = $request->validate([
                'products' => 'required|array',
                // Needed when editing: without it every saved product would be added again
                'products.*.item_id' => ['nullable', 'integer', Rule::exists('purchase_items', 'id')->where('purchase_id', $request->input('purchase_id'))],
                'products.*.id' => 'required|integer|exists:medicines,id',
                'products.*.purchase_price' => 'required|numeric',
                'products.*.price' => 'required|numeric',
                'products.*.qty' => 'required|integer|min:1',
                'products.*.batch_number' => 'nullable|string',
                'products.*.expiry_date' => 'nullable|date',
                'purchase_id' => 'nullable|integer',
                'date' => 'nullable|date',
                'invoice_number' => 'nullable|string|unique:purchases,invoice_number,' . $request->input('purchase_id'),
                'supplierId' => 'required|exists:suppliers,id',
                'totals' => 'required|array',
                'totals.subTotal' => 'required|numeric',
                'totals.originalSubTotal' => 'required|numeric',
                'totals.vat' => 'required|numeric',
                'totals.discountPercentage' => 'nullable|numeric',
                'totals.discountAmount' => 'nullable|numeric',
                'totals.shipping' => 'nullable|numeric',
                'totals.grandTotal' => 'required|numeric',
            ]);

            if ($validatedData['purchase_id'] == null) {
                DB::beginTransaction();
                // Step 2: Create a new purchase record
                try {
                    // Generate unique invoice number if not provided
                    $invoiceNumber = $validatedData['invoice_number'] ?? Purchase::generateInvoiceNumber();
                    
                    $purchase = Purchase::create([
                        'supplier_id' => $validatedData['supplierId'],
                        'user_id' => auth()->id(),
                        'invoice_number' => $invoiceNumber,
                        'sub_total' => $validatedData['totals']['subTotal'],
                        'tax' => $validatedData['totals']['vat'],
                        'discount_value' => $validatedData['totals']['discountAmount'],
                        'shipping' => $validatedData['totals']['shipping'],
                        'grand_total' => $validatedData['totals']['grandTotal'],
                        'date' => $validatedData['date'] ?? Carbon::now()->toDateString(),
                        'status' => PurchaseStatus::PENDING,
                    ]);

                    // Step 3: Create purchase items
                    foreach ($validatedData['products'] as $medicine) {
                        $existingMedicine = Medicine::findOrFail($medicine['id']);
                        
                        // Always generate a fresh unique batch number (ignore frontend value)
                        $batchNumber = Purchase::generateBatchNumber();
                        
                        PurchaseItem::create([
                            'purchase_id' => $purchase->id,
                            'medicine_id' => $medicine['id'],
                            'purchase_price' => $medicine['purchase_price'],
                            'price' => $medicine['price'],
                            'quantity' => $medicine['qty'],
                            'batch_number' => $batchNumber,
                            'expiry_date' => $medicine['expiry_date'] ?? null,
                        ]);

                        // Create or update batch stock
                        $currentBatchQty = BatchStock::where('medicine_id', $medicine['id'])
                            ->where('batch_number', $batchNumber)
                            ->value('quantity') ?? 0;
                        
                        BatchStock::updateOrCreate(
                            [
                                'medicine_id' => $medicine['id'],
                                'batch_number' => $batchNumber,
                            ],
                            [
                                'quantity' => $currentBatchQty + $medicine['qty'],
                                'expire_date' => $medicine['expiry_date'] ?? null,
                                'status' => 1,
                            ]
                        );

                        $existingMedicine->increment('quantity', $medicine['qty']);
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['error' => $e->getMessage()], 400);
                }
            } else {
                DB::beginTransaction();
                try {
                    $purchase = Purchase::findOrFail($validatedData['purchase_id']);
                    
                    // Only override status if purchase is in PENDING state; preserve other statuses
                    $newStatus = $purchase->status === PurchaseStatus::PENDING 
                        ? PurchaseStatus::PENDING 
                        : $purchase->status;
                    
                    $purchase->update([
                        'supplier_id' => $validatedData['supplierId'],
                        'user_id' => auth()->id(),
                        'invoice_number' => $validatedData['invoice_number'] ?? $purchase->invoice_number,
                        'sub_total' => $validatedData['totals']['subTotal'],
                        'tax' => $validatedData['totals']['vat'],
                        'discount_value' => $validatedData['totals']['discountAmount'],
                        'shipping' => $validatedData['totals']['shipping'],
                        'grand_total' => $validatedData['totals']['grandTotal'],
                        'date' => $validatedData['date'] ?? Carbon::now()->toDateString(),
                        'status' => $newStatus,
                    ]);
                    // Step 3: Update purchase items (preserve batch numbers)
                    foreach ($validatedData['products'] as $medicine) {
                        $existingMedicine = Medicine::findOrFail($medicine['id']); 
                        // Find the existing purchase item, if any, and get its quantity or set to 0
                        $oldPurchaseItem = PurchaseItem::find($medicine['item_id']??0);
                        $oldQuantity = $oldPurchaseItem ? $oldPurchaseItem->quantity : 0;
                        $oldBatchNumber = $oldPurchaseItem ? $oldPurchaseItem->batch_number : null;
                        
                        // PRESERVE existing batch number when editing (don't regenerate)
                        $batchNumberToUse = $oldBatchNumber ?? Purchase::generateBatchNumber();
                        
                        PurchaseItem::updateOrCreate(
                            [
                                'id' => $medicine['item_id'] ?? null
                            ],
                            [
                                'purchase_id' => $purchase->id,
                                'medicine_id' => $medicine['id'],
                                'purchase_price' => $medicine['purchase_price'],
                                'price' => $medicine['price'],
                                'quantity' => $medicine['qty'],
                                'batch_number' => $batchNumberToUse,
                                'expiry_date' => $medicine['expiry_date'] ?? null,
                            ]
                        );

                        // Update batch stock: adjust quantity difference only (batch number preserved)
                        if (!empty($batchNumberToUse)) {
                            $qtyDifference = $medicine['qty'] - $oldQuantity;
                            $currentBatchQty = BatchStock::where('medicine_id', $medicine['id'])
                                ->where('batch_number', $batchNumberToUse)
                                ->value('quantity') ?? 0;
                        
                        BatchStock::updateOrCreate(
                            [
                                'medicine_id' => $medicine['id'],
                                'batch_number' => $batchNumberToUse,
                            ],
                            [
                                'quantity' => $currentBatchQty + $qtyDifference,
                                'expire_date' => $medicine['expiry_date'] ?? null,
                                'status' => 1,
                            ]
                        );
                        }

                        // Adjust medicine stock: first add back the old quantity, then subtract the new
                        $existingMedicine->decrement('quantity', $oldQuantity);
                        $existingMedicine->increment('quantity', $medicine['qty']);
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['error' => $e->getMessage()], 400);
                }
            }
            // Step 4: Return a response
            return response()->json([
                'message' => 'Purchase saved successfully.',
                'purchase' => $purchase,
            ], 201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        if ($request->wantsJson()) {
            $purchase = Purchase::with(['items.medicine', 'supplier'])->findOrFail($id);
            return response()->json($purchase);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        abort_if(!auth()->user()->can('purchase_update'), 403);
        $purchase = Purchase::with('items', 'supplier')->findOrFail($id);
        return view('backend.purchase.edit-form', ['purchase' => $purchase]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {

        abort_if(!auth()->user()->can('purchase_update'), 403);
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Purchase $purchase)
    {
        abort_if(!auth()->user()->can('purchase_delete'), 403);

        try {
            // Delete associated purchase items first
            PurchaseItem::where('purchase_id', $purchase->id)->delete();
            
            // Delete the purchase
            $purchase->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Purchase deleted successfully',
                ]);
            }

            return redirect()->route('backend.admin.purchase.index')
                ->with('success', 'Purchase deleted successfully');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting purchase: ' . $e->getMessage(),
                ], 400);
            }

            return back()->with('error', 'Error deleting purchase: ' . $e->getMessage());
        }
    }

    public function bulkDelete(Request $request)
    {
        abort_if(!auth()->user()->can('purchase_delete'), 403);

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:purchases,id',
        ]);

        try {
            PurchaseItem::whereIn('purchase_id', $request->ids)->delete();
            Purchase::whereIn('id', $request->ids)->delete();

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' purchase(s) deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting purchases: ' . $e->getMessage(),
            ], 400);
        }
    }

    // purchaseProducts list by Purchase id
    public function purchaseProducts(Request $request, $id)
    {
        $purchase = Purchase::with('items.medicine')->findOrFail($id);
        return view('backend.purchase.products', compact('id', 'purchase'));
    }

    /**
     * Show the purchase approval panel for admins
     */
    public function approvalPanel()
    {
        return view('backend.purchase.approval');
    }

    public function updateStatus(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'status' => 'required|integer|in:' . implode(',', array_map(fn($case) => $case->value, PurchaseStatus::cases())),
        ]);

        try {
            $newStatus = PurchaseStatus::from($validated['status']);
            $purchase->update(['status' => $newStatus]);

            return response()->json([
                'success' => true,
                'message' => 'Purchase status updated to ' . $newStatus->label(),
                'status' => $newStatus->value,
                'status_label' => $newStatus->label(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage(),
            ], 400);
        }
    }

    // API endpoint to fetch purchase data for return modal
    public function getPurchaseData($id)
    {
        try {
            $purchase = Purchase::with(['supplier', 'items.medicine'])->findOrFail($id);
            
            return response()->json([
                'id' => $purchase->id,
                'supplier' => [
                    'id' => $purchase->supplier->id,
                    'name' => $purchase->supplier->name,
                    'address' => $purchase->supplier->address ?? 'N/A',
                ],
                'total_amount' => $purchase->grand_total,
                'date' => $purchase->date,
                'items' => $purchase->items->map(function($item) {
                    return [
                        'id' => $item->id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'medicine' => [
                            'name' => $item->medicine->name,
                        ]
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Purchase not found'], 404);
        }
    }

    /**
     * Get purchase data optimized for returns modal (lighter query)
     * Only fetches essential fields needed for return creation
     */
    public function getPurchaseQuick($id)
    {
        try {
            $purchase = Purchase::select('id', 'supplier_id', 'grand_total', 'date', 'invoice_number', 'status')
                ->with(['supplier:id,name,address', 'items:id,purchase_id,medicine_id,quantity,price,purchase_price', 'items.medicine:id,name'])
                ->findOrFail($id);
            
            return response()->json([
                'id' => $purchase->id,
                'invoice_number' => $purchase->invoice_number,
                'status' => $purchase->status->value,
                'vendor_name' => $purchase->supplier->name ?? '-',
                'supplier' => [
                    'id' => $purchase->supplier->id,
                    'name' => $purchase->supplier->name,
                    'address' => $purchase->supplier->address ?? 'N/A',
                ],
                'total_amount' => $purchase->grand_total,
                'date' => $purchase->date,
                'items' => $purchase->items->map(function($item) {
                    return [
                        'id' => $item->id,
                        'quantity' => $item->quantity,
                        'purchase_price' => $item->purchase_price,
                        'medicine' => [
                            'name' => $item->medicine->name ?? 'N/A',
                        ]
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Purchase not found'], 404);
        }
    }

    /**
     * Get all pending purchases for approval
     */
    public function getPendingPurchases()
    {
        try {
            $purchases = Purchase::where('status', '!=', PurchaseStatus::PAID)
                ->with(['supplier:id,name'])
                ->latest()
                ->get()
                ->map(function ($purchase) {
                    return [
                        'id' => $purchase->id,
                        'invoice_number' => $purchase->invoice_number,
                        'supplier' => $purchase->supplier->name ?? '-',
                        'total_amount' => $purchase->grand_total,
                        'date' => $purchase->date,
                        'status' => $purchase->status->value,
                        'status_label' => $purchase->status->label(),
                        'status_color' => $purchase->status->badgeColor(),
                    ];
                });

            return response()->json(['data' => $purchases]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
