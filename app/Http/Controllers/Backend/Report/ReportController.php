<?php

namespace App\Http\Controllers\Backend\Report;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Medicine;
use App\Models\OrderMedicine;
use App\Models\BatchStock;
use App\Models\PurchaseItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ReportController extends Controller
{

    public function saleReport(Request $request)
    {

        abort_if(!auth()->user()->can(abilities: 'reports_sales'), 403);
        // Get user input or set default values
        $start_date_input = $request->input('start_date', Carbon::today()->subDays(29)->format('Y-m-d'));
        $end_date_input = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Parse and set start date
        $start_date = Carbon::createFromFormat('Y-m-d', $start_date_input) ?: Carbon::today()->subDays(29)->startOfDay();
        $start_date = $start_date->startOfDay();

        // Parse and set end date
        $end_date = Carbon::createFromFormat('Y-m-d', $end_date_input) ?: Carbon::today()->endOfDay();
        $end_date = $end_date->endOfDay();
        // Retrieve orders within the date range with batch stock and product relationships
        $orders = Order::whereBetween('created_at', [$start_date, $end_date])
            ->with(['customer', 'products.batchStock', 'products.product.batchStocks'])
            ->get();

        // Calculate totals
        $data = [
            'orders' => $orders,
            'sub_total' => $orders->sum('sub_total'),
            'discount' => $orders->sum('discount'),
            'paid' => $orders->sum('paid'),
            'due' => $orders->sum('due'),
            'total' => $orders->sum('total'),
            'start_date' => $start_date->format('M d, Y'),
            'end_date' => $end_date->format('M d, Y'),
        ];

        return view('backend.reports.sale-report', $data);
    }
    public function saleSummery(Request $request)
    {

        abort_if(!auth()->user()->can('reports_summary'), 403);
        // Get user input or set default values
        $start_date_input = $request->input('start_date', Carbon::today()->subDays(29)->format('Y-m-d'));
        $end_date_input = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Parse and set start date
        $start_date = Carbon::createFromFormat('Y-m-d', $start_date_input) ?: Carbon::today()->subDays(29)->startOfDay();
        $start_date = $start_date->startOfDay();

        // Parse and set end date
        $end_date = Carbon::createFromFormat('Y-m-d', $end_date_input) ?: Carbon::today()->endOfDay();
        $end_date = $end_date->endOfDay();
        // Retrieve orders within the date range
        $orders = Order::whereBetween('created_at', [$start_date, $end_date])->get();

        // Calculate totals
        $data = [
            'sub_total' => $orders->sum('sub_total'),
            'discount' => $orders->sum('discount'),
            'paid' => $orders->sum('paid'),
            'due' => $orders->sum('due'),
            'total' => $orders->sum('total'),
            'start_date' => $start_date->format('M d, Y'),
            'end_date' => $end_date->format('M d, Y'),
        ];

        return view('backend.reports.sale-summery', $data);
    }
   public function inventoryReport(Request $request)
{
    abort_if(!auth()->user()->can('reports_inventory'), 403);
 
    if ($request->ajax()) {
        $medicines = Medicine::with('unit')
            ->latest()
            ->get();
 
        return DataTables::of($medicines)
            ->addIndexColumn()
            ->addColumn('name', fn($medicine) => $medicine->name)
            ->addColumn('sku', fn($medicine) => $medicine->sku)
            ->addColumn('price', function ($medicine) {
                $price = $medicine->getAttribute('discounted_price');
                $regularPrice = $medicine->getAttribute('price');
                $displayPrice = $price ?? $regularPrice ?? '';
 
                if (
                    $regularPrice !== null &&
                    $displayPrice !== '' &&
                    (float) $regularPrice > (float) $displayPrice
                ) {
                    return $displayPrice . '<br><del>' . $regularPrice . '</del>';
                }
 
                return $displayPrice;
            })
            ->addColumn('quantity', function ($medicine) {
                // The stock the POS sells from. Batches keep the quantity received, so their total never goes down.
                $unit = optional($medicine->unit)->short_name;
 
                return $medicine->quantity . ($unit ? ' ' . $unit : '');
            })
            ->rawColumns(['price'])
            ->toJson();
    }
 
    return view('backend.reports.inventory');
}



public function batchStockReport(Request $request)

{

    abort_if(!auth()->user()->can('reports_inventory'), 403);
 
    if ($request->ajax() || $request->wantsJson() || $request->has('search') || $request->has('filter')) {

        $batchStocks = BatchStock::with(['medicine' => function ($query) {

            $query->select('id', 'name', 'sku', 'unit_id');

        }])->active();
 
        if ($request->has('search') && $request->search) {

            $search = $request->search;
 
            $batchStocks->where(function ($q) use ($search) {

                $q->where('batch_number', 'LIKE', "%{$search}%")

                    ->orWhereHas('medicine', function ($query) use ($search) {

                        $query->where('name', 'LIKE', "%{$search}%");

                    });

            });

        }
 
        if ($request->has('filter') && $request->filter) {

            if ($request->filter == 'expired') {

                $batchStocks->expired();

            } elseif ($request->filter == 'expiring_soon') {

                $batchStocks->expiringSoon();

            } elseif ($request->filter == 'valid') {

                // Same meaning as the VALID status below: not expired and not expiring within 30 days
                $batchStocks->where(fn ($query) => $query->whereNull('expire_date')
                    ->orWhere('expire_date', '>', now()->addDays(30)->toDateString()));

            }

        }
 
        $data = $batchStocks->latest()->get();
 
        $formatted = $data->map(function ($batch) {

            if ($batch->isExpired()) {

                $status_class = 'danger';

                $status_text = 'EXPIRED';

            } elseif ($batch->isExpiringSoon()) {

                $status_class = 'warning';

                $status_text = 'NEAR EXPIRY';

            } else {

                $status_class = 'success';

                $status_text = 'VALID';

            }
 
            $sold_quantity = OrderMedicine::where('batch_stock_id', $batch->id)

                ->sum('quantity');
 
            $available_quantity = $batch->quantity - $sold_quantity;
 
            $sales = OrderMedicine::where('batch_stock_id', $batch->id)

                ->with([

                    'order' => function ($q) {

                        $q->select('id', 'invoice_number', 'created_at', 'customer_id');

                    },

                    'order.customer' => function ($q) {

                        $q->select('id', 'name', 'phone');

                    },

                ])

                ->get();
 
            $sales_history = $sales->map(function ($sale) {

                return [

                    'invoice' => $sale->order->invoice_number,

                    'customer' => $sale->order->customer ? $sale->order->customer->name : 'N/A',

                    'quantity' => $sale->quantity,

                    'date' => $sale->order->created_at->format('Y-m-d H:i'),

                ];

            })->toArray();
 
            return [

                'product_id' => $batch->medicine->id,

                'product_name' => $batch->medicine->name,

                'sku' => $batch->medicine->sku,

                'batch_number' => $batch->batch_number,

                'quantity' => $batch->quantity,

                'sold_quantity' => $sold_quantity,

                'available_quantity' => $available_quantity,

                'expire_date_formatted' => $batch->expire_date

                    ? $batch->expire_date->format('Y-m-d')

                    : 'N/A',

                'status_class' => $status_class,

                'status_text' => $status_text,

                'sales_history' => $sales_history,

            ];

        });
 
        return response()->json($formatted->toArray());

    }
 
    return view('backend.reports.batch-stock');

}
 

    public function returnsReport(Request $request)
    {
        abort_if(!auth()->user()->can('reports_returns'), 403);

        // Get user input or set default values
        $start_date_input = $request->input('start_date', Carbon::today()->subDays(29)->format('Y-m-d'));
        $end_date_input = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Parse and set start date
        $start_date = Carbon::createFromFormat('Y-m-d', $start_date_input) ?: Carbon::today()->subDays(29)->startOfDay();
        $start_date = $start_date->startOfDay();

        // Parse and set end date
        $end_date = Carbon::createFromFormat('Y-m-d', $end_date_input) ?: Carbon::today()->endOfDay();
        $end_date = $end_date->endOfDay();

        // Fetch customer returns (from order products)
        $customerReturns = OrderMedicine::with(['medicine', 'order.customer'])
            ->whereBetween('updated_at', [$start_date, $end_date])
            ->where('return_quantity', '>', 0)
            ->latest()
            ->get();

        // Fetch supplier returns (from purchase items)
        $supplierReturns = PurchaseItem::with(['product', 'purchase.supplier'])
            ->whereBetween('updated_at', [$start_date, $end_date])
            ->where('return_quantity', '>', 0)
            ->latest()
            ->get();

        // Calculate customer return totals
        $customerReturnValue = $customerReturns->sum(function($item) {
            return $item->return_quantity * ($item->total / $item->quantity);
        });

        $customerReturnQty = $customerReturns->sum('return_quantity');

        // Calculate supplier return totals
        $supplierReturnValue = $supplierReturns->sum(function($item) {
            return $item->return_quantity * $item->purchase_price;
        });

        $supplierReturnQty = $supplierReturns->sum('return_quantity');

        // Calculate grand totals
        $totalReturnValue = $customerReturnValue + $supplierReturnValue;
        $totalReturnQty = $customerReturnQty + $supplierReturnQty;

        $data = [
            'customerReturns' => $customerReturns,
            'supplierReturns' => $supplierReturns,
            'customerReturnValue' => $customerReturnValue,
            'customerReturnQty' => $customerReturnQty,
            'supplierReturnValue' => $supplierReturnValue,
            'supplierReturnQty' => $supplierReturnQty,
            'totalReturnValue' => $totalReturnValue,
            'totalReturnQty' => $totalReturnQty,
            'start_date' => $start_date->format('M d, Y'),
            'end_date' => $end_date->format('M d, Y'),
        ];

        return view('backend.reports.returns-report', $data);
    }

    /**
     * Global Stock Overview
     */
    public function globalStockOverview(Request $request)
    {
        abort_if(!auth()->user()->can('reports_inventory'), 403);
        
        $searchTerm = $request->input('search', '');
        $showLowStockOnly = $request->has('low_stock');
        
        // Get all medicines with their batch stocks and calculate totals
        $medicines = Medicine::with('batchStocks', 'unit')
            ->when($searchTerm, function($q) use ($searchTerm) {
                $q->where(function($query) use ($searchTerm) {
                    $query->where('name', 'LIKE', "%{$searchTerm}%")
                          ->orWhere('sku', $searchTerm);
                });
            })
            ->get()
            ->map(function($medicine) {
                $totalQty = $medicine->batchStocks->sum('quantity');
                $soldQty = OrderMedicine::where('medicine_id', $medicine->id)
                 ->sum('quantity');
                
                $availableQty = $totalQty - $soldQty;


                return [
                    'id' => $medicine->id,
                    'name' => $medicine->name,
                    'sku' => $medicine->sku,
                    'total_quantity' => $totalQty,
                    'sold_quantity' => $soldQty,
                    'available_quantity' => $availableQty,
                    'unit' => $medicine->unit->short_name ?? '',
                    'batches_count' => $medicine->batchStocks->count(),
                ];
            });
        
        // Filter by low stock if requested
        if ($showLowStockOnly) {
            $medicines = $medicines->filter(function($medicine) {
                return $medicine['available_quantity'] <= 10; // Low stock threshold
            });
        }
        
        // Calculate overview metrics
        $totalMedicines = Medicine::count();
        $inStockMedicines = Medicine::whereHas('batchStocks', function($q) {
            $q->where('quantity', '>', 0);
        })->count();
        $lowStockMedicines = Medicine::whereHas('batchStocks', function($q) {
            $q->where('quantity', '<=', 10)->where('quantity', '>', 0);
        })->count();
        $outOfStockMedicines = Medicine::whereDoesntHave('batchStocks', function($q) {
            $q->where('quantity', '>', 0);
        })->count();
        
        $data = [
            'medicines' => $medicines,
            'totalProducts' => $totalMedicines,
            'inStockProducts' => $inStockMedicines,
            'lowStockProducts' => $lowStockMedicines,
            'outOfStockProducts' => $outOfStockMedicines,
            'searchTerm' => $searchTerm,
            'showLowStockOnly' => $showLowStockOnly,
        ];
        
        return view('backend.inventory.global-stock-overview', $data);
    }
}
?>