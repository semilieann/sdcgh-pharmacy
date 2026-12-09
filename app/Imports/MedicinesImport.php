<?php

namespace App\Imports;

use App\Enums\PurchaseStatus;
use App\Models\Medicine;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;

class MedicinesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Skip empty rows
        if (empty($row['name']) || empty($row['sku'])) {
            return null;
        }

        // Find or create brand, category, and unit
        $brand = Brand::firstOrCreate(['name' => $row['brand']]);
        $category = Category::firstOrCreate(['name' => $row['category']]);
        $unit = Unit::firstOrCreate(
            ['title' => $row['unit']],
            ['short_name' => $row['unit']]
        );

        $sku = $row['sku'];
        $originalSku = $sku;
        $counter = 1;
        // Check for SKU uniqueness
        while (Medicine::where('sku', $sku)->exists()) {
            // Append a counter to the original SKU to make it unique
            $sku = $originalSku . '-' . $counter;
            $counter++;
        }
        
        // Create the medicine with initial quantity = 0
        // Quantity will be incremented when batch stock is approved
        $medicine = Medicine::create([
            'name' => $row['name'],
            'generic_name' => $row['generic_name'] ?? null,
            'sku' => $sku,
            'description' => $row['description'] ?? null,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'price' => $row['price'] ?? 0,
            'discount' => $row['discount'] ?? 0,
            'discount_type' => $row['discount_type'] ?? 'fixed',
            'purchase_price' => $row['purchase_price'] ?? 0,
            'requires_prescription' => $row['requires_prescription'] ?? 0,
            'quantity' => 0, // Start at 0, will be incremented when batch is approved
            'status' => $row['status'] ?? 1
        ]);

        // Create purchase record (status will be PENDING waiting for approval)
        $purchase = Purchase::create([
            'supplier_id' => $row['supplier_id'] ?? 1,
            'user_id' => Auth::id(),
            'sub_total' => ($row['purchase_price'] ?? 0) * ($row['quantity'] ?? 0),
            'tax' => 0,
            'discount_value' => 0,
            'discount_type' => 'fixed',
            'shipping' => 0,
            'grand_total' => ($row['purchase_price'] ?? 0) * ($row['quantity'] ?? 0),
            'status' => PurchaseStatus::PENDING,
            'date' => !empty($row['purchase_date']) ? $row['purchase_date'] : now()
        ]);

        // Create purchase item record with batch and expiry information
        $batchNumber = Purchase::generateBatchNumber();
        \Log::info('MEDICINE IMPORT: Generated batch: ' . $batchNumber);
        
        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'medicine_id' => $medicine->id,
            'purchase_price' => $row['purchase_price'] ?? 0,
            'price' => $row['price'] ?? 0,
            'quantity' => (int)($row['quantity'] ?? 0),
            'batch_number' => $batchNumber,
            'expiry_date' => !empty($row['batch_expiry_date']) ? $row['batch_expiry_date'] : null,
        ]);
    }
}
