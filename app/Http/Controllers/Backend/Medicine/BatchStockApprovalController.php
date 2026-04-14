<?php

namespace App\Http\Controllers\Backend\Medicine;

use App\Http\Controllers\Controller;
use App\Models\BatchStock;
use App\Services\BatchStockApprovalService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BatchStockApprovalController extends Controller
{
    protected $approvalService;

    public function __construct(BatchStockApprovalService $approvalService)
    {
        $this->approvalService = $approvalService;
    }

    /**
     * Display a listing of pending batch stocks awaiting approval
     */
    public function index(Request $request)
    {
        // Only admins can access this
        abort_if(!auth()->user()->can('batch_stock_approve'), 403);

        if ($request->ajax()) {
            $pendingBatches = $this->approvalService->getAllPendingBatchStocks();

            return DataTables::of($pendingBatches)
                ->addIndexColumn()
                ->addColumn('medicine_name', fn($data) => $data->medicine->name)
                ->addColumn('medicine_sku', fn($data) => $data->medicine->sku)
                ->addColumn('batch_number', fn($data) => '<code>' . $data->batch_number . '</code>')
                ->addColumn('quantity', fn($data) => $data->quantity)
                ->addColumn('expire_date', fn($data) => $data->expire_date ? $data->expire_date->format('d M, Y') : '<span class="text-muted">-</span>')
                ->addColumn('supplier', fn($data) => $data->purchase?->supplier->name ?? '-')
                ->addColumn('purchase_invoice', fn($data) => $data->purchase?->invoice_number ?? '-')
                ->addColumn('approval_status', fn($data) => '<span class="badge bg-warning">Pending Approval</span>')
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group">
                        <button type="button" class="btn btn-sm bg-gradient-success btn-flat" onclick="approveBatch(' . $data->id . ')">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button type="button" class="btn btn-sm bg-gradient-danger btn-flat" onclick="rejectBatch(' . $data->id . ')">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </div>';
                })
                ->rawColumns(['batch_number', 'expire_date', 'approval_status', 'action'])
                ->toJson();
        }

        return view('backend.batch-stocks.approval.index');
    }

    /**
     * Show details of a pending batch stock
     */
    public function show($id)
    {
        abort_if(!auth()->user()->can('batch_stock_approve'), 403);

        $batchStock = BatchStock::with(['medicine', 'purchase.supplier', 'purchase.items'])
            ->where('approval_status', 0) // Only show pending
            ->findOrFail($id);

        return view('backend.batch-stocks.approval.show', compact('batchStock'));
    }

    /**
     * Approve one or more pending batch stocks
     */
    public function approve(Request $request)
    {
        abort_if(!auth()->user()->can('batch_stock_approve'), 403);

        $validated = $request->validate([
            'batch_stock_ids' => 'required|array',
            'batch_stock_ids.*' => 'integer|exists:batch_stocks,id',
        ]);

        try {
            $this->approvalService->approveBatchStocks($validated['batch_stock_ids'], auth()->id());

            return response()->json([
                'success' => true,
                'message' => count($validated['batch_stock_ids']) . ' batch stock(s) approved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error approving batch stocks: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Reject one or more pending batch stocks
     */
    public function reject(Request $request)
    {
        abort_if(!auth()->user()->can('batch_stock_approve'), 403);

        $validated = $request->validate([
            'batch_stock_ids' => 'required|array',
            'batch_stock_ids.*' => 'integer|exists:batch_stocks,id',
        ]);

        try {
            $this->approvalService->rejectBatchStocks($validated['batch_stock_ids']);

            return response()->json([
                'success' => true,
                'message' => count($validated['batch_stock_ids']) . ' batch stock(s) rejected',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting batch stocks: ' . $e->getMessage(),
            ], 400);
        }
    }
}
