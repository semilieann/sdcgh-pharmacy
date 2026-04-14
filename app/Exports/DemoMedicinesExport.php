<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class DemoMedicinesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return collect(
            [
                [
                    'name' => 'Paracetamol 500mg',
                    'sku' => 'MEDI001',
                    'description' => 'Pain and fever relief medication',
                    'category' => 'Medicines',
                    'brand' => 'PharmaCare',
                    'unit' => 'tablet',
                    'price' => 15.00,
                    'discount' => 0.00,
                    'discount_type' => 'fixed',
                    'purchase_price' => 10.00,
                    'requires_prescription' => 0,
                    'quantity' => 500,
                    'batch_expiry_date' => '2026-12-31',
                    'supplier_id' => 1,
                    'purchase_date' => date('Y-m-d'),
                    'status' => '1'
                ],
                [
                    'name' => 'Amoxicillin 250mg',
                    'sku' => 'MEDI002',
                    'description' => 'Antibiotic - requires doctor prescription',
                    'category' => 'Medicines',
                    'brand' => 'PharmaCare',
                    'unit' => 'capsule',
                    'price' => 45.00,
                    'discount' => 5.00,
                    'discount_type' => 'percentage',
                    'purchase_price' => 30.00,
                    'requires_prescription' => 1,
                    'quantity' => 200,
                    'batch_expiry_date' => '2026-06-30',
                    'supplier_id' => 1,
                    'purchase_date' => date('Y-m-d'),
                    'status' => '1'
                ],
                [
                    'name' => 'Vitamin C 500mg',
                    'sku' => 'SUPP001',
                    'description' => 'Immune system booster supplement',
                    'category' => 'Supplements',
                    'brand' => 'HealthPlus',
                    'unit' => 'tablet',
                    'price' => 25.00,
                    'discount' => 10.00,
                    'discount_type' => 'fixed',
                    'purchase_price' => 18.00,
                    'requires_prescription' => 0,
                    'quantity' => 300,
                    'batch_expiry_date' => '2027-03-31',
                    'supplier_id' => 1,
                    'purchase_date' => date('Y-m-d'),
                    'status' => '1'
                ],
                [
                    'name' => 'Metformin 500mg',
                    'sku' => 'MEDI003',
                    'description' => 'Diabetes management - prescription required',
                    'category' => 'Medicines',
                    'brand' => 'Diabetescare',
                    'unit' => 'tablet',
                    'price' => 35.00,
                    'discount' => 0.00,
                    'discount_type' => 'fixed',
                    'purchase_price' => 25.00,
                    'requires_prescription' => 1,
                    'quantity' => 150,
                    'batch_expiry_date' => '2026-08-31',
                    'supplier_id' => 1,
                    'purchase_date' => date('Y-m-d'),
                    'status' => '1'
                ],
                [
                    'name' => 'Aspirin 100mg',
                    'sku' => 'MEDI004',
                    'description' => 'Cardio-protective aspirin',
                    'category' => 'Medicines',
                    'brand' => 'PharmaCare',
                    'unit' => 'tablet',
                    'price' => 20.00,
                    'discount' => 15,
                    'discount_type' => 'percentage',
                    'purchase_price' => 12.00,
                    'requires_prescription' => 0,
                    'quantity' => 400,
                    'batch_expiry_date' => '2026-10-31',
                    'supplier_id' => 1,
                    'purchase_date' => date('Y-m-d'),
                    'status' => '1'
                ],
            ]
        );
    }

    public function headings(): array
    {
        return [
            'name',
            'sku',
            'description',
            'category',
            'brand',
            'unit',
            'price',
            'discount',
            'discount_type',
            'purchase_price',
            'requires_prescription',
            'quantity',
            'batch_expiry_date',
            'supplier_id',
            'purchase_date',
            'status',
        ];
    }
}
