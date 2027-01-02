<?php

namespace App\Http\Controllers\Backend\Pos;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderTransaction;
use App\Models\PosCart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $orders = Order::with([
                'customer', 
                'products.batchStock', 
                'products.product.batchStocks'
            ])->get();
            return DataTables::of($orders)
                ->addIndexColumn()
                ->addColumn('saleId', fn($data) => "#" . $data->id)
                ->addColumn('invoice_number', fn($data) => $data->invoice_number ?? 'N/A')
                ->addColumn('customer', fn($data) => $data->customer->name ?? '-')
                ->addColumn('item', fn($data) => $data->total_item)
                ->addColumn('batch_number', function($data) {
                    // Get batch numbers from all order medicines
                    $batchNumbers = $data->products->map(function($orderMedicine) {
                        // First try direct batch stock relationship
                        if ($orderMedicine->batchStock) {
                            return $orderMedicine->batchStock->batch_number;
                        }
                        // Fallback: get from medicine's batch stocks
                        if ($orderMedicine->medicine && $orderMedicine->medicine->batchStocks->count() > 0) {
                            return $orderMedicine->medicine->batchStocks->first()->batch_number;
                        }
                        return null;
                    })->filter()->unique()->implode(', ');
                    return $batchNumbers ?: 'N/A';
                })
                ->addColumn('discount', fn($data) => number_format($data->total_discount, 2, '.', ''))
                ->addColumn('total', fn($data) => number_format($data->total, 2, '.', ''))
                ->addColumn('status', function($data) {
                    // Check if order has any returns
                    $hasReturns = $data->products->where('return_quantity', '>', 0)->count() > 0;
                    $totalReturned = $data->products->where('return_quantity', '>', 0)->sum('return_quantity');
                    $totalItems = $data->products->sum('quantity');
                    
                    $statusBadge = '';
                    
                    // Add return status if applicable
                    if ($hasReturns) {
                        if ($totalReturned == $totalItems) {
                            $statusBadge .= '<span class="badge bg-warning">Fully Returned</span> ';
                        } else {
                            $statusBadge .= '<span class="badge bg-info">Partially Returned</span> ';
                        }
                    }
                    
                    // Add payment status
                    $paymentBadge = $data->status
                        ? '<span class="badge bg-primary">Paid</span>'
                        : '<span class="badge bg-danger">Due</span>';
                    
                    return $statusBadge . $paymentBadge;
                })
                ->addColumn('action', function ($data) {
                    $buttons = '<div class="btn-group" role="group">';
                    $buttons .= '<button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';
                    $buttons .= '<i class="fas fa-cog"></i> Actions';
                    $buttons .= '</button>';
                    $buttons .= '<div class="dropdown-menu dropdown-menu-right">';
                    
                    $buttons .= '<a class="dropdown-item" href="' . route('backend.admin.orders.invoice', $data->id) . '"><i class="fas fa-file-invoice mr-2"></i> Invoice</a>';
                    $buttons .= '<a class="dropdown-item" href="' . route('backend.admin.orders.pos-invoice', $data->id) . '"><i class="fas fa-receipt mr-2"></i> POS Invoice</a>';
                    
                    if (!$data->status) {
                        $buttons .= '<div class="dropdown-divider"></div>';
                        $buttons .= '<a class="dropdown-item" href="' . route('backend.admin.due.collection', $data->id) . '"><i class="fas fa-money-bill-wave mr-2"></i> Due Collection</a>';
                    }
                    
                    $buttons .= '<div class="dropdown-divider"></div>';
                    $buttons .= '<a class="dropdown-item" href="' . route('backend.admin.orders.transactions', $data->id) . '"><i class="fas fa-exchange-alt mr-2"></i> Transactions</a>';
                    
                    $buttons .= '</div>';
                    $buttons .= '</div>';
                    return $buttons;
                })
                ->rawColumns(['saleId', 'invoice_number', 'customer', 'item', 'batch_number', 'discount', 'total', 'status', 'action'])
                ->toJson();
        }
        return view('backend.orders.index');
    }

    public function returned(Request $request)
    {
        if ($request->ajax()) {
            $returns = \App\Models\OrderMedicine::with(['medicine', 'order.customer', 'batchStock', 'medicine.batchStocks'])
                ->where('return_quantity', '>', 0)
                ->get();

            return DataTables::of($returns)
                ->addIndexColumn()
                ->addColumn('saleId', fn($data) => "#" . $data->order->id)
                ->addColumn('customer', fn($data) => $data->order->customer->name ?? '-')
                ->addColumn('product', fn($data) => $data->medicine->name ?? '-')
                ->addColumn('batch_number', function($data) {
                    // Try direct batch stock first
                    if ($data->batchStock) {
                        return $data->batchStock->batch_number;
                    }
                    // Fallback to product's batch stocks
                    if ($data->medicine && $data->medicine->batchStocks->count() > 0) {
                        return $data->medicine->batchStocks->first()->batch_number;
                    }
                    return 'N/A';
                })
                ->addColumn('original_qty', fn($data) => $data->quantity)
                ->addColumn('return_qty', fn($data) => $data->return_quantity)
                ->addColumn('original_amount', fn($data) => number_format($data->total, 2, '.', ''))
                ->addColumn('return_amount', fn($data) => number_format(($data->total / $data->quantity) * $data->return_quantity, 2, '.', ''))
                ->addColumn('return_reason', fn($data) => '<small>' . Str::limit($data->return_reason ?? 'N/A', 30) . '</small>')
                ->addColumn('date', fn($data) => $data->updated_at->format('M d, Y'))
                ->addColumn('action', function ($data) {
                    $buttons = '';
                    $buttons .= '<a class="btn btn-info btn-sm" href="' . route('backend.admin.orders.invoice', $data->order->id) . '"><i class="fas fa-file-invoice"></i> View Sale</a>';
                    return $buttons;
                })
                ->rawColumns(['saleId', 'customer', 'product', 'batch_number', 'original_qty', 'return_qty', 'original_amount', 'return_amount', 'return_reason', 'date', 'action'])
                ->toJson();
        }
        return view('backend.orders.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => [
                'required',
                'exists:customers,id',
                'integer', // Ensure customer_id is an integer
            ],
            'order_discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'paid' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ], [
            'customer_id.required' => 'Please select a customer.',
            'customer_id.exists' => 'The selected customer does not exist.',
            'order_discount.numeric' => 'The order discount must be a number.',
            'paid.numeric' => 'The amount paid must be a number.',
        ]);
        $carts = PosCart::with('medicine')->where('user_id', auth()->id())->get();
        $order = Order::create([
            'customer_id' => $request->customer_id,
            'user_id' => $request->user()->id,
        ]);
        $totalAmountOrder = 0;
        $vatableAmount = 0;
        $orderDiscount = $request->order_discount;
        foreach ($carts as $cart) {
            $mainTotal = $cart->medicine->price * $cart->quantity;
            $totalAfterDiscount = $cart->medicine->discounted_price * $cart->quantity;
            $discount = $mainTotal - $totalAfterDiscount;
            
            // Final price, after the VAT exemption and discount of a senior citizen if applicable
            $finalTotal = round($cart->unitPrice() * $cart->quantity, 2);
            $totalAmountOrder += $finalTotal;
            if ($cart->item_discount_percent <= 0) {
                $vatableAmount += $finalTotal;
            }
            
            // Get the first available batch stock for this medicine
            $batchStock = \App\Models\BatchStock::where('medicine_id', $cart->medicine->id)
                ->where('quantity', '>', 0)
                ->first();
            
            $order->products()->create([
                'quantity' => $cart->quantity,
                'price' => $cart->medicine->price,
                'purchase_price' => $cart->medicine->purchase_price,
                'sub_total' => $mainTotal,
                'discount' => $discount,
                'total' => $finalTotal,
                'medicine_id' => $cart->medicine->id,
                'batch_stock_id' => $batchStock ? $batchStock->id : null,
                'item_discount_percent' => $cart->item_discount_percent,
                'item_discount' => $cart->item_discount * $cart->quantity,
            ]);
            $cart->medicine->quantity = $cart->medicine->quantity - $cart->quantity;
            $cart->medicine->save();
        }
        $total = $totalAmountOrder - $orderDiscount;
        // VAT = total / 112 * 12 (for display/tax purposes only), on the part that is not VAT exempt
        $vatableShare = $totalAmountOrder > 0 ? $vatableAmount / $totalAmountOrder : 0;
        $vat = ($total * $vatableShare / 112) * 12;
        // Total remains the same (subtotal - discount), VAT is just for display
        $due = $total - $request->paid;
        $order->sub_total = $totalAmountOrder;
        $order->discount = $orderDiscount;
        $order->vat = round((float)$vat, 2);
        $order->paid = $request->paid;
        $order->total = round((float)$total, 2);
        $order->due = round((float)$due, 2);
        $order->status = round((float)$due, 2) <= 0;
        $order->save();
        //create order transaction
        if ($request->paid > 0) {
            $orderTransaction = $order->transactions()->create([
                'amount' => $request->paid,
                'customer_id' => $order->customer_id,
                'user_id' => auth()->id(),
                'paid_by' => 'cash',
            ]);
        }

        $carts = PosCart::where('user_id', auth()->id())->delete();
        return response()->json(['message' => 'Order completed successfully', 'order' => $order], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function invoice($id)
    {
        $order = Order::with(['customer', 'products.product'])->findOrFail($id);
        return view('backend.orders.print-invoice', compact('order'));
    }
    public function collection(Request $request, $id)
    {

        $order = Order::findOrFail($id);
        if ($request->isMethod('post')) {
            $data = $request->validate([
                'amount' => 'required|numeric|min:1',
            ]);


            $due = $order->due - $data['amount'];
            $paid = $order->paid + $data['amount'];
            $order->due = round((float)$due, 2);
            $order->paid = round((float)$paid, 2);
            $order->status = round((float)$due, 2) <= 0;
            $order->save();
            $collection_amount = $data['amount'];
            //create order transaction

            $orderTransaction = $order->transactions()->create([
                'amount' => $data['amount'],
                'customer_id' => $order->customer_id,
                'user_id' => auth()->id(),
                'paid_by' => 'cash',
            ]);
            return to_route('backend.admin.collectionInvoice', $orderTransaction->id);
        }
        return view('backend.orders.collection.create', compact('order'));
    }

    //collection invoice by order_transaction id
    public function collectionInvoice($id)
    {
        $transaction = OrderTransaction::findOrFail($id);
        $collection_amount = $transaction->amount;
        $order = $transaction->order;
        return view('backend.orders.collection.invoice', compact('order', 'collection_amount', 'transaction'));
    }
    //transactions by order id
    public function transactions($id)
    {
        $order = Order::with('transactions')->findOrFail($id);
        return view('backend.orders.collection.index', compact('order'));
    }

    public function posInvoice($id)
    {
        $order = Order::with(['customer', 'products.product'])->findOrFail($id);
        $maxWidth = readConfig('receiptMaxwidth')??'300px';
        return view('backend.orders.pos-invoice', compact('order', 'maxWidth'));
    }

    // API endpoint to fetch order data for return modal
    public function getOrderData($id)
    {
        try {
            $order = Order::with(['customer', 'products.product'])->findOrFail($id);
            
            return response()->json([
                'id' => $order->id,
                'customer' => [
                    'id' => $order->customer->id,
                    'name' => $order->customer->name,
                    'address' => $order->customer->address ?? 'N/A',
                ],
                'total' => $order->total,
                'sub_total' => $order->sub_total,
                'discount' => $order->discount,
                'paid' => $order->paid,
                'due' => $order->due,
                'products' => $order->products->map(function($product) {
                    return [
                        'id' => $product->id,
                        'quantity' => $product->quantity,
                        'product' => [
                            'name' => $product->product->name,
                        ]
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Order not found'], 404);
        }
    }

    /**
     * Get all invoice numbers for debugging
     */
    public function listInvoices()
    {
        $invoices = Order::select('id', 'invoice_number', 'customer_id', 'total')
            ->with('customer:id,name')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();
        
        return response()->json($invoices);
    }

    /**
     * Get order data by invoice number (ultra-optimized)
     * Uses raw queries for maximum speed
     */
    public function getOrderByInvoice($invoiceNumber)
    {
        try {
            // Use raw query for absolute maximum speed
            $order = Order::selectRaw('id, invoice_number, customer_id, total, sub_total, discount, paid, due')
                ->where('invoice_number', $invoiceNumber)
                ->first();
            
            if (!$order) {
                return response()->json(['error' => 'Invoice not found'], 404);
            }
            
            // Get customer separately with minimal columns
            $customer = DB::table('customers')
                ->select('id', 'name', 'address')
                ->where('id', $order->customer_id)
                ->first();
            
            // Get medicines with minimal columns using join
            $products = DB::table('order_medicines')
                ->join('medicines', 'order_medicines.medicine_id', '=', 'medicines.id')
                ->select('order_medicines.id', 'order_medicines.quantity', 'order_medicines.total', 'order_medicines.medicine_id', 'medicines.name')
                ->where('order_medicines.order_id', $order->id)
                ->get();
            
            // Transform medicines
            $productsData = $products->map(function($p) {
                return [
                    'id' => $p->id,
                    'quantity' => (int) $p->quantity,
                    'total' => (float) $p->total,
                    'product' => [
                        'id' => (int) $p->medicine_id,
                        'name' => $p->name,
                    ]
                ];
            })->toArray();
            
            return response()->json([
                'success' => true,
                'id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'address' => $customer->address ?? 'N/A',
                ],
                'total' => (float) $order->total,
                'sub_total' => (float) $order->sub_total,
                'discount' => (float) $order->discount,
                'paid' => (float) $order->paid,
                'due' => (float) $order->due,
                'products' => $productsData,
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error fetching invoice', 'message' => $e->getMessage()], 500);
        }
    }
}
