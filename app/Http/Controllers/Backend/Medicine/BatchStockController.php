<?php

namespace App\Http\Controllers\Backend\Medicine;

use App\Http\Controllers\Controller;
use App\Models\BatchStock;
use App\Models\Medicine;
use App\Models\OrderMedicine;
use Illuminate\Http\Request;

class BatchStockController extends Controller
{
    /**
     * Display batch stocks for a medicine
     */
    public function index($medicineId)
    {
        abort_if(!auth()->user()->can('product_view'), 403);
        
        $medicine = Medicine::findOrFail($medicineId);
        $batchStocks = $medicine->batchStocks()->latest()->get();
        
        return view('backend.products.batch-stocks.index', compact('medicine', 'batchStocks'));
    }

    /**
     * Show the form for creating a new batch stock
     */
    public function create($medicineId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $medicine = Medicine::findOrFail($medicineId);
        return view('backend.products.batch-stocks.create', compact('medicine'));
    }

    /**
     * Store a newly created batch stock
     */
    public function store(Request $request, $medicineId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $validated = $request->validate([
            'batch_number' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'expire_date' => 'nullable|date|after:today',
        ]);

        $medicine = Medicine::findOrFail($medicineId);
        
        // Check if batch already exists
        $existingBatch = $medicine->batchStocks()
            ->where('batch_number', $validated['batch_number'])
            ->first();

        if ($existingBatch) {
            // Update quantity if batch exists
            $existingBatch->quantity += $validated['quantity'];
            $existingBatch->save();
        } else {
            // Create new batch stock
            $medicine->batchStocks()->create($validated);
        }

        $this->changeStock($medicine, $validated['quantity']);

        return redirect()->route('backend.admin.medicines.batch-stocks.index', $medicine->id)
            ->with('success', 'Batch stock added successfully!');
    }

    /**
     * Show the form for editing a batch stock
     */
    public function edit($medicineId, $batchStockId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $medicine = Medicine::findOrFail($medicineId);
        $batchStock = $medicine->batchStocks()->findOrFail($batchStockId);
        
        return view('backend.products.batch-stocks.edit', compact('medicine', 'batchStock'));
    }

    /**
     * Update a batch stock
     */
    public function update(Request $request, $medicineId, $batchStockId)
    {
        abort_if(!auth()->user()->can('product_update'), 403);
        
        $validated = $request->validate([
            'batch_number' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'expire_date' => 'nullable|date',
        ]);

        $medicine = Medicine::findOrFail($medicineId);
        $batchStock = $medicine->batchStocks()->findOrFail($batchStockId);
        
        $change = $validated['quantity'] - $batchStock->quantity;
        $batchStock->update($validated);

        $this->changeStock($medicine, $change);

        return redirect()->route('backend.admin.medicines.batch-stocks.index', $medicine->id)
            ->with('success', 'Batch stock updated successfully!');
    }

    /**
     * Delete a batch stock
     */
    public function destroy($medicineId, $batchStockId)
    {
        abort_if(!auth()->user()->can('product_delete'), 403);
        
        $medicine = Medicine::findOrFail($medicineId);
        $batchStock = $medicine->batchStocks()->findOrFail($batchStockId);
        
        // Only what is left of the batch goes away: its sold items already left the stock
        $left = $batchStock->quantity - OrderMedicine::where('batch_stock_id', $batchStock->id)->sum('quantity');
        $batchStock->delete();

        $this->changeStock($medicine, -max(0, $left));

        return redirect()->back()->with('success', 'Batch stock deleted successfully!');
    }

    /**
     * Add to or take from the medicine's stock. Batches keep the quantity received, so setting
     * the stock to their total would bring back everything already sold.
     */
    private function changeStock(Medicine $medicine, int $change): void
    {
        $medicine->update(['quantity' => max(0, $medicine->quantity + $change)]);
    }
}
