<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\Controller;
use App\Models\BatchStock;
use App\Models\Product;
use Illuminate\Http\Request;

class BatchStockController extends Controller
{
    /**
     * Display batch stocks for a product
     */
    public function index($productId)
    {
        abort_if(!auth()->user()->can('product_view'), 403);
        
        $product = Product::findOrFail($productId);
        $batchStocks = $product->batchStocks()->latest()->get();
        
        return view('backend.products.batch-stocks.index', compact('product', 'batchStocks'));
    }

    /**
     * Show the form for creating a new batch stock
     */
    public function create($productId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $product = Product::findOrFail($productId);
        return view('backend.products.batch-stocks.create', compact('product'));
    }

    /**
     * Store a newly created batch stock
     */
    public function store(Request $request, $productId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $validated = $request->validate([
            'batch_number' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'expire_date' => 'nullable|date|after:today',
        ]);

        $product = Product::findOrFail($productId);
        
        // Check if batch already exists
        $existingBatch = $product->batchStocks()
            ->where('batch_number', $validated['batch_number'])
            ->first();

        if ($existingBatch) {
            // Update quantity if batch exists
            $existingBatch->quantity += $validated['quantity'];
            $existingBatch->save();
        } else {
            // Create new batch stock
            $product->batchStocks()->create($validated);
        }

        // Update product total quantity
        $totalQuantity = $product->batchStocks()->sum('quantity');
        $product->update(['quantity' => $totalQuantity]);

        return redirect()->route('backend.admin.products.batch-stocks.index', $product->id)
            ->with('success', 'Batch stock added successfully!');
    }

    /**
     * Show the form for editing a batch stock
     */
    public function edit($productId, $batchStockId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $product = Product::findOrFail($productId);
        $batchStock = $product->batchStocks()->findOrFail($batchStockId);
        
        return view('backend.products.batch-stocks.edit', compact('product', 'batchStock'));
    }

    /**
     * Update a batch stock
     */
    public function update(Request $request, $productId, $batchStockId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $validated = $request->validate([
            'batch_number' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'expire_date' => 'nullable|date',
        ]);

        $product = Product::findOrFail($productId);
        $batchStock = $product->batchStocks()->findOrFail($batchStockId);
        
        $batchStock->update($validated);

        // Update product total quantity
        $totalQuantity = $product->batchStocks()->sum('quantity');
        $product->update(['quantity' => $totalQuantity]);

        return redirect()->route('backend.admin.products.batch-stocks.index', $product->id)
            ->with('success', 'Batch stock updated successfully!');
    }

    /**
     * Delete a batch stock
     */
    public function destroy($productId, $batchStockId)
    {
        abort_if(!auth()->user()->can('product_delete'), 403);
        
        $product = Product::findOrFail($productId);
        $batchStock = $product->batchStocks()->findOrFail($batchStockId);
        
        $batchStock->delete();

        // Update product total quantity
        $totalQuantity = $product->batchStocks()->sum('quantity');
        $product->update(['quantity' => $totalQuantity]);

        return redirect()->back()->with('success', 'Batch stock deleted successfully!');
    }
}
