<?php

namespace App\Http\Controllers\Backend\Pos;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineResource;
use App\Models\PosCart;
use App\Models\Medicine;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $cartItems = PosCart::where('user_id', auth()->id())
                ->with(['product', 'product.batchStocks', 'medicine'])
                ->latest('created_at')
                ->get()
                ->map(function ($item) {
                    $item->row_total = round($item->unitPrice() * $item->quantity, 2);
                    $item->vat_exemption = $item->vatExemption();

                    // Add batch number info from batch stocks
                    if ($item->product->batchStocks && $item->product->batchStocks->count() > 0) {
                        $item->product->batch_number = $item->product->batchStocks->first()->batch_number;
                        $item->product->expire_date = $item->product->batchStocks->first()->expire_date ? $item->product->batchStocks->first()->expire_date->format('M d, Y') : null;
                    } else {
                        $item->product->batch_number = null;
                        $item->product->expire_date = null;
                    }
                    
                    return $item;
                });
            $total = $cartItems->sum('row_total');
            return response()->json([
                'carts' => $cartItems,
                'total' => round($total, 2)
            ]);
        }
        // clear cart
        PosCart::where('user_id', auth()->id())->delete();
        return view('backend.cart.index');
    }
    public function getProducts(Request $request)
    {
        $medicines = Medicine::query()->active()->stocked()->with(['batchStocks', 'category', 'brand', 'unit']);
        
        // Search by name if provided
        $medicines->when($request->search, function ($query, $search) {
            $query->where('name', 'LIKE', "%{$search}%");
        });

        // Search by barcode if provided
        $medicines->when($request->barcode, function ($query, $barcode) {
            $query->where('sku', $barcode);
        });
        
        $medicines = $medicines->orderBy('name')->paginate(96);
        
        if (request()->wantsJson()) {
            return MedicineResource::collection($medicines);
        }
    }

    public function store(Request $request)
    {
        // Validate request input
        $request->validate([
            'id' => 'required|exists:medicines,id',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        $medicine_id = $request->id;
        $customerId = $request->customer_id;
        $itemDiscountPercent = $request->item_discount_percent ?? 0;

        // Fetch the medicine
        $medicine = Medicine::find($medicine_id);

        // Check if the medicine is active and has sufficient stock
        if (!$medicine->status) {
            return response()->json(['message' => 'Medicine is not available'], 400);
        }

        if ($medicine->quantity <= 0) {
            return response()->json(['message' => 'Insufficient stock available'], 400);
        }

        // Check prescription requirement if customer is selected
        if ($customerId) {
            $customer = \App\Models\Customer::find($customerId);
            if ($customer) {
                $prescriptionCheck = \App\Services\PrescriptionValidationService::validatePrescriptionForCart($customer, $medicine);
                if (!$prescriptionCheck['valid']) {
                    return response()->json([
                        'message' => $prescriptionCheck['message'],
                        'requires_prescription' => true,
                    ], 400);
                }
            }
        }

        // Fetch the cart item for the current user and medicine
        $cartItem = PosCart::where('user_id', auth()->id())->where('product_id', $medicine_id)->first();

        if ($cartItem) {
            // If the medicine is already in the cart, increment the quantity
            if ($cartItem->quantity < $medicine->quantity) {
                $cartItem->quantity += 1;
                $cartItem->save();
                return response()->json(['message' => 'Quantity updated', 'quantity' => $cartItem->quantity], 200);
            } else {
                return response()->json(['message' => 'Cannot add more, stock limit reached'], 400);
            }
        } else {
            // If not in the cart, create a new cart item
            $cart = new PosCart();
            $cart->user_id = auth()->id();
            $cart->product_id = $medicine_id;
            $cart->quantity = 1;
            $cart->applySeniorDiscount((float) $itemDiscountPercent);
            $cart->save();
            return response()->json(['message' => 'Medicine added to cart', 'quantity' => 1], 201);
        }
    }

    public function increment(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:pos_carts,id'
        ]);

        $cart = PosCart::with('medicine')->findOrFail($request->id);
        if ($cart->medicine->quantity <= 0) {
            return response()->json(['message' => 'Insufficient stock available'], 400);
        }
        if ($cart->quantity == $cart->medicine->quantity) {
            return response()->json(['message' => 'Cannot add more, stock limit reached'], 400);
        }
        $cart->quantity = $cart->quantity + 1;
        $cart->save();
        return response()->json(['message' => 'Cart Updated successfully'], 200);
    }
    public function decrement(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:pos_carts,id'
        ]);
        $cart = PosCart::findOrFail($request->id);
        if ($cart->quantity <= 1) {
            return response()->json(['message' => 'Quantity cannot be less than 1.'], 400);
        }
        $cart->quantity = $cart->quantity - 1;
        $cart->save();
        return response()->json(['message' => 'Cart Updated successfully'], 200);
    }
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:pos_carts,id'
        ]);

        $cart = PosCart::findOrFail($request->id);
        $cart->delete();

        return response()->json(['message' => 'Item successfully deleted'], 200);
    }
    public function empty()
    {
        $deletedCount = PosCart::where('user_id', auth()->id())->delete();

        if ($deletedCount > 0) {
            return response()->json(['message' => 'Cart successfully cleared'], 200);
        }

        return response()->json(['message' => 'Cart is already empty'], 204);
    }

    public function applyForeignDiscount(Request $request)
    {
        $request->validate([
            'discount_percent' => 'required|numeric|min:0|max:100',
        ]);

        $discountPercent = $request->discount_percent;

        // Update all cart items for the current user
        $cartItems = PosCart::where('user_id', auth()->id())->with('medicine')->get();

        foreach ($cartItems as $item) {
            $item->applySeniorDiscount((float) $discountPercent);
            $item->save();
        }

        return response()->json(['message' => 'Discount applied to all items'], 200);
    }
}
