<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Medicine;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        // Unit lookups
        $tablet = Unit::where('title', 'Tablet')->first();
        $capsule = Unit::where('title', 'Capsule')->first();
        $syrup = Unit::where('title', 'Syrup')->first();
        $drops = Unit::where('title', 'Drops')->first();
        $bottle = Unit::where('title', 'Bottle')->first();
        $lozenge = Unit::where('title', 'Lozenge')->first();
        $spray = Unit::where('title', 'Spray')->first();
        $gelTube = Unit::where('title', 'Gel Tube')->first();
        $ointment = Unit::where('title', 'Ointment')->first();
        $piece = Unit::where('title', 'Piece')->first();
        $box = Unit::where('title', 'Box')->first();
        $roll = Unit::where('title', 'Roll')->first();
        $unitPc = Unit::where('title', 'Unit')->first();

        $medicines = [
            // === Flu, Cold and Sore Throat ===
            ['name' => 'Bioflu Tablet', 'brand' => 'Bioflu', 'unit' => $tablet, 'price' => 12.00, 'purchase_price' => 8.00],
            ['name' => 'Neozep Drops 10mL', 'brand' => 'Neozep Drops', 'unit' => $drops, 'price' => 85.00, 'purchase_price' => 60.00],
            ['name' => 'Neozep Drops 15mL', 'brand' => 'Neozep Drops', 'unit' => $drops, 'price' => 115.00, 'purchase_price' => 80.00],
            ['name' => 'Solmux Pediatric 60mL Syrup', 'brand' => 'Solmux Pediatric', 'unit' => $syrup, 'price' => 95.00, 'purchase_price' => 65.00],
            ['name' => 'Solmux Pediatric 120mL Syrup', 'brand' => 'Solmux Pediatric', 'unit' => $syrup, 'price' => 160.00, 'purchase_price' => 110.00],
            ['name' => 'Difflam Lozenge', 'brand' => 'Difflam', 'unit' => $lozenge, 'price' => 18.00, 'purchase_price' => 12.00],
            ['name' => 'Difflam Spray 30mL', 'brand' => 'Difflam', 'unit' => $spray, 'price' => 320.00, 'purchase_price' => 230.00],
            ['name' => 'Strepsils Lozenge', 'brand' => 'Strepsils', 'unit' => $lozenge, 'price' => 12.00, 'purchase_price' => 8.00],
            ['name' => 'Tamiflu 75mg Capsule', 'brand' => 'Tamiflu', 'unit' => $capsule, 'price' => 85.00, 'purchase_price' => 65.00],

            // === Pain Relief ===
            ['name' => 'Calpol 120mg/5mL Syrup 60mL', 'brand' => 'Calpol', 'unit' => $syrup, 'price' => 75.00, 'purchase_price' => 50.00],
            ['name' => 'Calpol Infant Drops 15mL', 'brand' => 'Calpol', 'unit' => $drops, 'price' => 95.00, 'purchase_price' => 65.00],
            ['name' => 'Tempra Syrup 60mL', 'brand' => 'Tempra', 'unit' => $syrup, 'price' => 68.00, 'purchase_price' => 45.00],
            ['name' => 'Tempra Forte Drops 15mL', 'brand' => 'Tempra', 'unit' => $drops, 'price' => 90.00, 'purchase_price' => 60.00],
            ['name' => 'Medicol Advance 200mg', 'brand' => 'Medicol Advance', 'unit' => $capsule, 'price' => 10.00, 'purchase_price' => 6.50],
            ['name' => 'Medicol Advance 400mg', 'brand' => 'Medicol Advance', 'unit' => $capsule, 'price' => 15.00, 'purchase_price' => 10.00],
            ['name' => 'Orajel Gel 5.3g', 'brand' => 'Orajel', 'unit' => $gelTube, 'price' => 180.00, 'purchase_price' => 130.00],
            ['name' => 'Ponstan 500mg Tablet', 'brand' => 'Ponstan', 'unit' => $tablet, 'price' => 18.00, 'purchase_price' => 12.00],
            ['name' => 'Imigran 50mg Tablet', 'brand' => 'Imigran', 'unit' => $tablet, 'price' => 120.00, 'purchase_price' => 85.00],

            // === Eye Care ===
            ['name' => 'Eye Mo Regular 7.5mL', 'brand' => 'Eye Mo', 'unit' => $bottle, 'price' => 85.00, 'purchase_price' => 58.00],
            ['name' => 'Eye Mo Regular 15mL', 'brand' => 'Eye Mo', 'unit' => $bottle, 'price' => 140.00, 'purchase_price' => 95.00],
            ['name' => 'Systane Ultra 10mL', 'brand' => 'Systane Ultra', 'unit' => $bottle, 'price' => 450.00, 'purchase_price' => 320.00],
            ['name' => 'Tobrex Eye Drops 5mL', 'brand' => 'Tobrex', 'unit' => $drops, 'price' => 280.00, 'purchase_price' => 200.00],
            ['name' => 'Tobrex Eye Ointment 3.5g', 'brand' => 'Tobrex', 'unit' => $ointment, 'price' => 300.00, 'purchase_price' => 210.00],
            ['name' => 'Tobradex Eye Drops 5mL', 'brand' => 'Tobradex', 'unit' => $drops, 'price' => 380.00, 'purchase_price' => 270.00],
            ['name' => 'Tobradex Eye Ointment 3.5g', 'brand' => 'Tobradex', 'unit' => $ointment, 'price' => 400.00, 'purchase_price' => 285.00],

            // === Hypertension ===
            ['name' => 'Norvasc 5mg Tablet', 'brand' => 'Norvasc', 'unit' => $tablet, 'price' => 28.00, 'purchase_price' => 18.00],
            ['name' => 'Norvasc 10mg Tablet', 'brand' => 'Norvasc', 'unit' => $tablet, 'price' => 42.00, 'purchase_price' => 28.00],
            ['name' => 'Cozaar 50mg Tablet', 'brand' => 'Cozaar', 'unit' => $tablet, 'price' => 32.00, 'purchase_price' => 22.00],
            ['name' => 'Cozaar 100mg Tablet', 'brand' => 'Cozaar', 'unit' => $tablet, 'price' => 48.00, 'purchase_price' => 33.00],
            ['name' => 'Neobloc 50mg Tablet', 'brand' => 'Neobloc', 'unit' => $tablet, 'price' => 15.00, 'purchase_price' => 10.00],
            ['name' => 'Neobloc 100mg Tablet', 'brand' => 'Neobloc', 'unit' => $tablet, 'price' => 22.00, 'purchase_price' => 15.00],

            // === Diabetes ===
            ['name' => 'Glucophage 500mg Tablet', 'brand' => 'Glucophage', 'unit' => $tablet, 'price' => 12.00, 'purchase_price' => 8.00],
            ['name' => 'Glucophage 850mg Tablet', 'brand' => 'Glucophage', 'unit' => $tablet, 'price' => 18.00, 'purchase_price' => 12.00],
            ['name' => 'Diamicron MR 60mg Tablet', 'brand' => 'Diamicron MR', 'unit' => $tablet, 'price' => 32.00, 'purchase_price' => 22.00],
            ['name' => 'Janumet 50/500mg Tablet', 'brand' => 'Janumet', 'unit' => $tablet, 'price' => 55.00, 'purchase_price' => 38.00],
            ['name' => 'Janumet 50/1000mg Tablet', 'brand' => 'Janumet', 'unit' => $tablet, 'price' => 62.00, 'purchase_price' => 43.00],

            // === First Aid ===
            ['name' => 'Betadine Solution 15mL', 'brand' => 'Betadine', 'unit' => $bottle, 'price' => 45.00, 'purchase_price' => 30.00],
            ['name' => 'Betadine Solution 60mL', 'brand' => 'Betadine', 'unit' => $bottle, 'price' => 120.00, 'purchase_price' => 82.00],
            ['name' => 'Cleene Ethyl Alcohol 250mL', 'brand' => 'Cleene', 'unit' => $bottle, 'price' => 55.00, 'purchase_price' => 35.00],
            ['name' => 'Cleene Ethyl Alcohol 500mL', 'brand' => 'Cleene', 'unit' => $bottle, 'price' => 90.00, 'purchase_price' => 60.00],
        ];

        foreach ($medicines as $med) {
            $brand = Brand::where('name', $med['brand'])->first();
            if (!$brand) {
                continue;
            }

            $sku = 'MED-' . strtoupper(Str::random(8));

            Medicine::updateOrCreate(
                ['name' => $med['name']],
                [
                    'slug' => Str::slug($med['name']),
                    'sku' => $sku,
                    'category_id' => $brand->category_id,
                    'brand_id' => $brand->id,
                    'unit_id' => $med['unit']?->id,
                    'type' => $brand->type,
                    'suitable_age' => $brand->suitable_age,
                    'price' => $med['price'],
                    'purchase_price' => $med['purchase_price'],
                    'quantity' => 100,
                    'status' => true,
                    'requires_prescription' => $brand->type === 'Rx' ? true : false,
                ]
            );
        }
    }
}
