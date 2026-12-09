<?php
 
namespace App\Imports;
 
use App\Enums\PurchaseStatus;
use App\Models\Medicine;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
 
class MedicinesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['name']) || empty($row['sku'])) {
            return null;
        }
 
        $supplierId = filter_var(
            $row['supplier_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
 
        if ($supplierId === false || !Supplier::whereKey($supplierId)->exists()) {
            throw ValidationException::withMessages([
                'file' => 'Provide a supplier_id matching an existing vendor.',
            ]);
        }
 
        $userId = Auth::id();
 
        if ($userId === null) {
            throw ValidationException::withMessages([
                'file' => 'You must be logged in to import medicines.',
            ]);
        }
 
        DB::transaction(function () use ($row, $supplierId, $userId) {
            $brand = Brand::firstOrCreate(['name' => $row['brand']]);
            $category = Category::firstOrCreate(['name' => $row['category']]);
            $unit = Unit::firstOrCreate(
                ['title' => $row['unit']],
                ['short_name' => $row['unit']]
            );
 
            $sku = $row['sku'];
            $originalSku = $sku;
            $counter = 1;
 
            while (Medicine::where('sku', $sku)->exists()) {
                $sku = $originalSku . '-' . $counter;
                $counter++;
            }
 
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
                'quantity' => 0,
                'status' => $row['status'] ?? 1,
            ]);
 
            $purchase = Purchase::create([
                'supplier_id' => $supplierId,
                'user_id' => $userId,
                'sub_total' => ($row['purchase_price'] ?? 0)
                    * ($row['quantity'] ?? 0),
                'tax' => 0,
                'discount_value' => 0,
                'discount_type' => 'fixed',
                'shipping' => 0,
                'grand_total' => ($row['purchase_price'] ?? 0)
                    * ($row['quantity'] ?? 0),
                'status' => PurchaseStatus::PENDING,
                'date' => !empty($row['purchase_date'])
                    ? $row['purchase_date']
                    : now(),
            ]);
 
            $batchNumber = Purchase::generateBatchNumber();
            Log::info('MEDICINE IMPORT: Generated batch: ' . $batchNumber);
 
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'medicine_id' => $medicine->id,
                'purchase_price' => $row['purchase_price'] ?? 0,
                'price' => $row['price'] ?? 0,
                'quantity' => (int) ($row['quantity'] ?? 0),
                'batch_number' => $batchNumber,
                'expiry_date' => !empty($row['batch_expiry_date'])
                    ? $row['batch_expiry_date']
                    : null,
            ]);
        });
 
        return null;
    }
}