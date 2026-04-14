<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $fluCold = Category::where('name', 'Flu, Cold and Sore Throat')->first();
        $painRelief = Category::where('name', 'Pain Relief')->first();
        $eyeCare = Category::where('name', 'Eye Care')->first();
        $hypertension = Category::where('name', 'Hypertension')->first();
        $diabetes = Category::where('name', 'Diabetes')->first();
        $firstAid = Category::where('name', 'First Aid and Medical Supplies')->first();

        // 1. Respiratory & Pediatric Care (Flu, Cold, & Sore Throat)
        $respiratoryBrands = [
            ['name' => 'Bioflu', 'generic_name' => 'Paracetamol + Phenylephrine + Chlorphenamine', 'supplier_name' => 'Unilab', 'type' => 'OTC', 'suitable_age' => 'Adult', 'unit' => 'Tablet'],
            ['name' => 'Neozep Drops', 'generic_name' => 'Phenylephrine + Chlorphenamine', 'supplier_name' => 'Unilab', 'type' => 'OTC', 'suitable_age' => 'Pediatric', 'unit' => '10mL / 15mL bottle'],
            ['name' => 'Solmux Pediatric', 'generic_name' => 'Carbocisteine', 'supplier_name' => 'Unilab', 'type' => 'OTC', 'suitable_age' => 'Pediatric', 'unit' => '60mL / 120mL syrup'],
            ['name' => 'Difflam', 'generic_name' => 'Benzydamine HCl', 'supplier_name' => 'iNova Pharma', 'type' => 'OTC', 'suitable_age' => 'Adult', 'unit' => 'Lozenges / Spray'],
            ['name' => 'Strepsils', 'generic_name' => 'Dichlorobenzyl Alcohol', 'supplier_name' => 'Reckitt', 'type' => 'OTC', 'suitable_age' => 'Adult', 'unit' => 'Lozenge'],
            ['name' => 'Tamiflu', 'generic_name' => 'Oseltamivir', 'supplier_name' => 'Roche', 'type' => 'Rx', 'suitable_age' => 'All Ages', 'unit' => 'Capsule'],
        ];

        foreach ($respiratoryBrands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand['name']],
                [
                    'generic_name' => $brand['generic_name'],
                    'supplier_name' => $brand['supplier_name'],
                    'category_id' => $fluCold?->id,
                    'type' => $brand['type'],
                    'suitable_age' => $brand['suitable_age'],
                    'unit' => $brand['unit'],
                    'status' => true,
                ]
            );
        }

        // 2. Pain Relief (General, Tooth, Child Pain & Migraine)
        $painBrands = [
            ['name' => 'Calpol', 'generic_name' => 'Paracetamol', 'supplier_name' => 'Haleon (GSK)', 'type' => 'OTC', 'suitable_age' => 'Pediatric', 'unit' => 'Syrup / Drops'],
            ['name' => 'Tempra', 'generic_name' => 'Paracetamol', 'supplier_name' => 'Taisho', 'type' => 'OTC', 'suitable_age' => 'Pediatric', 'unit' => 'Syrup / Drops'],
            ['name' => 'Medicol Advance', 'generic_name' => 'Ibuprofen', 'supplier_name' => 'Unilab', 'type' => 'OTC', 'suitable_age' => 'Adult', 'unit' => 'Cap'],
            ['name' => 'Orajel', 'generic_name' => 'Benzocaine', 'supplier_name' => 'Church & Dwight', 'type' => 'OTC', 'suitable_age' => 'All Ages', 'unit' => 'Gel tube'],
            ['name' => 'Ponstan', 'generic_name' => 'Mefenamic Acid', 'supplier_name' => 'Pfizer', 'type' => 'Rx', 'suitable_age' => 'Adult', 'unit' => 'Tablet'],
            ['name' => 'Imigran', 'generic_name' => 'Sumatriptan', 'supplier_name' => 'GSK', 'type' => 'Rx', 'suitable_age' => 'Adult', 'unit' => 'Tablet'],
        ];

        foreach ($painBrands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand['name']],
                [
                    'generic_name' => $brand['generic_name'],
                    'supplier_name' => $brand['supplier_name'],
                    'category_id' => $painRelief?->id,
                    'type' => $brand['type'],
                    'suitable_age' => $brand['suitable_age'],
                    'unit' => $brand['unit'],
                    'status' => true,
                ]
            );
        }

        // 3. Eye Care (Drops & Ointments)
        $eyeCareBrands = [
            ['name' => 'Eye Mo', 'generic_name' => 'Tetrahydrozoline HCl', 'supplier_name' => 'Combiphar', 'type' => 'OTC', 'suitable_age' => 'Adult', 'unit' => '7.5mL / 15mL bottle'],
            ['name' => 'Systane Ultra', 'generic_name' => 'Polyethylene Glycol', 'supplier_name' => 'Alcon', 'type' => 'OTC', 'suitable_age' => 'All Ages', 'unit' => '10mL bottle'],
            ['name' => 'Tobrex', 'generic_name' => 'Tobramycin', 'supplier_name' => 'Alcon', 'type' => 'Rx', 'suitable_age' => 'All Ages', 'unit' => 'Drops / Ointment'],
            ['name' => 'Tobradex', 'generic_name' => 'Tobramycin + Dexamethasone', 'supplier_name' => 'Alcon', 'type' => 'Rx', 'suitable_age' => 'Adult', 'unit' => 'Drops / Ointment'],
        ];

        foreach ($eyeCareBrands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand['name']],
                [
                    'generic_name' => $brand['generic_name'],
                    'supplier_name' => $brand['supplier_name'],
                    'category_id' => $eyeCare?->id,
                    'type' => $brand['type'],
                    'suitable_age' => $brand['suitable_age'],
                    'unit' => $brand['unit'],
                    'status' => true,
                ]
            );
        }

        // 4. Hypertension - All Rx
        $hypertensionBrands = [
            ['name' => 'Norvasc', 'generic_name' => 'Amlodipine', 'supplier_name' => 'Pfizer', 'unit' => 'Tablet'],
            ['name' => 'Cozaar', 'generic_name' => 'Losartan', 'supplier_name' => 'MSD', 'unit' => 'Tablet'],
            ['name' => 'Neobloc', 'generic_name' => 'Metoprolol', 'supplier_name' => 'Unilab', 'unit' => 'Tablet'],
        ];

        foreach ($hypertensionBrands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand['name']],
                [
                    'generic_name' => $brand['generic_name'],
                    'supplier_name' => $brand['supplier_name'],
                    'category_id' => $hypertension?->id,
                    'type' => 'Rx',
                    'suitable_age' => 'Adult',
                    'unit' => $brand['unit'],
                    'status' => true,
                ]
            );
        }

        // 5. Diabetes - All Rx
        $diabetesBrands = [
            ['name' => 'Glucophage', 'generic_name' => 'Metformin', 'supplier_name' => 'Merck Inc.', 'unit' => 'Tablet'],
            ['name' => 'Diamicron MR', 'generic_name' => 'Gliclazide', 'supplier_name' => 'Servier', 'unit' => 'Tablet'],
            ['name' => 'Janumet', 'generic_name' => 'Sitagliptin + Metformin', 'supplier_name' => 'MSD', 'unit' => 'Tablet'],
        ];

        foreach ($diabetesBrands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand['name']],
                [
                    'generic_name' => $brand['generic_name'],
                    'supplier_name' => $brand['supplier_name'],
                    'category_id' => $diabetes?->id,
                    'type' => 'Rx',
                    'suitable_age' => 'Adult',
                    'unit' => $brand['unit'],
                    'status' => true,
                ]
            );
        }

        // 6. First Aid & Medical Supplies
        $firstAidBrands = [
            ['name' => 'Mediplast', 'generic_name' => null, 'supplier_name' => 'Philusa Corp.', 'type' => 'OTC', 'suitable_age' => 'All Ages', 'unit' => 'Box / Pouch'],
            ['name' => 'Betadine', 'generic_name' => 'Povidone-Iodine', 'supplier_name' => null, 'type' => 'OTC', 'suitable_age' => 'All Ages', 'unit' => '15mL / 60mL bottle'],
            ['name' => 'Cleene', 'generic_name' => 'Ethyl Alcohol', 'supplier_name' => 'Philusa', 'type' => 'OTC', 'suitable_age' => 'All Ages', 'unit' => '60mL / 250mL / 500mL'],
            ['name' => 'Band-Aid', 'generic_name' => null, 'supplier_name' => 'Johnson & Johnson', 'type' => 'OTC', 'suitable_age' => 'All Ages', 'unit' => 'Piece / Box of 10s'],
            ['name' => 'Micropore', 'generic_name' => null, 'supplier_name' => '3M', 'type' => 'OTC', 'suitable_age' => 'All Ages', 'unit' => '1 roll'],
            ['name' => 'Omron', 'generic_name' => null, 'supplier_name' => 'Omron Healthcare', 'type' => null, 'suitable_age' => 'All Ages', 'unit' => '1 unit'],
            ['name' => 'OneTouch', 'generic_name' => null, 'supplier_name' => 'LifeScan', 'type' => null, 'suitable_age' => 'All Ages', 'unit' => '1 unit'],
            ['name' => 'FreeStyle', 'generic_name' => null, 'supplier_name' => 'Abbott', 'type' => null, 'suitable_age' => 'All Ages', 'unit' => 'Box of 25s / 50s'],
        ];

        foreach ($firstAidBrands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand['name']],
                [
                    'generic_name' => $brand['generic_name'],
                    'supplier_name' => $brand['supplier_name'],
                    'category_id' => $firstAid?->id,
                    'type' => $brand['type'],
                    'suitable_age' => $brand['suitable_age'],
                    'unit' => $brand['unit'],
                    'status' => true,
                ]
            );
        }
    }
}
