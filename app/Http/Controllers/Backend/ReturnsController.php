<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderMedicine;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;

class ReturnsController extends Controller
{
    public function index(Request $request)
    {
        // Fetch customer returns
        $customerReturns = OrderMedicine::with(['medicine', 'order.customer'])
            ->where('return_quantity', '>', 0)
            ->latest()
            ->paginate(10, ['*'], 'customer_page');

        // Fetch supplier returns
        $supplierReturns = PurchaseItem::with(['product', 'purchase.supplier'])
            ->where('return_quantity', '>', 0)
            ->latest()
            ->paginate(10, ['*'], 'supplier_page');

        // Calculate totals
        $customerReturnValue = OrderMedicine::where('return_quantity', '>', 0)
            ->selectRaw('SUM(return_quantity * (total / quantity)) as total')
            ->first()
            ->total ?? 0;

        $supplierReturnValue = PurchaseItem::where('return_quantity', '>', 0)
            ->selectRaw('SUM(return_quantity * price) as total')
            ->first()
            ->total ?? 0;

        // Fetch recent invoices for the modal helper
        $recentInvoices = Order::select('id', 'invoice_number', 'customer_id', 'total')
            ->with('customer:id,name')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        return view('backend.returns.index', compact(
            'customerReturns',
            'supplierReturns',
            'customerReturnValue',
            'supplierReturnValue',
            'recentInvoices'
        ));
    }

    public function show($id, $type = 'customer')
    {
        if ($type === 'customer') {
            $return = OrderMedicine::with(['medicine', 'order.customer'])
                ->findOrFail($id);
        } else {
            $return = PurchaseItem::with(['product', 'purchase.supplier'])
                ->findOrFail($id);
        }

        return view('backend.returns.show', compact('return', 'type'));
    }

    public function processReturn(Request $request, $id, $type = 'customer')
    {
        $request->validate([
            'return_quantity' => 'required|integer|min:1',
            'return_reason' => 'required|string|max:500',
        ]);

        if ($type === 'customer') {
            $return = OrderMedicine::findOrFail($id);
        } else {
            $return = PurchaseItem::findOrFail($id);
        }

        $return->update([
            'return_quantity' => $request->return_quantity,
            'return_reason' => $request->return_reason,
        ]);

        return redirect()->route('backend.admin.returns.index')
            ->with('success', 'Return processed successfully');
    }

    public function isProcessOrderReturn(Request $request, $orderId)
    {
        $request->validate([
            'returns' => 'required|array|min:1',
            'returns.*.order_product_id' => 'required|integer|exists:order_products,id',
            'returns.*.quantity' => 'required|integer|min:1',
            'returns.*.reason' => 'required|string|max:500',
        ]);

        try {
            foreach ($request->returns as $returnItem) {
                $orderProduct = OrderMedicine::findOrFail($returnItem['order_product_id']);
                
                // Validate that return quantity doesn't exceed ordered quantity
                if ($returnItem['quantity'] > $orderProduct->quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Return quantity exceeds ordered quantity for product: ' . $orderProduct->product->name,
                    ], 422);
                }

                $orderProduct->update([
                    'return_quantity' => $returnItem['quantity'],
                    'return_reason' => $returnItem['reason'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Returns processed successfully',
                'redirect' => route('backend.admin.returns.index'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing returns: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Save a single customer return from the modal form
     */
    public function storeCustomerReturn(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'order_product_id' => 'required|integer|exists:order_products,id',
            'return_quantity' => 'required|integer|min:1',
            'return_reason' => 'required|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $orderProduct = OrderMedicine::findOrFail($request->order_product_id);
            
            // Validate that return quantity doesn't exceed ordered quantity
            if ($request->return_quantity > $orderProduct->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Return quantity cannot exceed ordered quantity (' . $orderProduct->quantity . ')',
                ], 422);
            }

            // Update the order product with return information
            $orderProduct->update([
                'return_quantity' => $request->return_quantity,
                'return_reason' => $request->return_reason,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Return recorded successfully',
                'data' => [
                    'id' => $orderProduct->id,
                    'order_id' => $orderProduct->order_id,
                    'product_id' => $orderProduct->product_id,
                    'return_quantity' => $orderProduct->return_quantity,
                    'return_reason' => $orderProduct->return_reason,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error recording return: ' . $e->getMessage(),
            ], 500);
        }
    }

}
