<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['title' => 'Piece', 'short_name' => 'pcs'],
            ['title' => 'Kilogram', 'short_name' => 'kg'],
            ['title' => 'Liter', 'short_name' => 'L'],
            ['title' => 'Meter', 'short_name' => 'm'],
            ['title' => 'Dozen', 'short_name' => 'dz'],
            ['title' => 'Box', 'short_name' => 'box'],
            ['title' => 'Tablet', 'short_name' => 'tab'],
            ['title' => 'Capsule', 'short_name' => 'cap'],
            ['title' => 'Syrup', 'short_name' => 'syr'],
            ['title' => 'Drops', 'short_name' => 'drp'],
            ['title' => 'Bottle', 'short_name' => 'btl'],
            ['title' => 'Lozenge', 'short_name' => 'loz'],
            ['title' => 'Spray', 'short_name' => 'spr'],
            ['title' => 'Gel Tube', 'short_name' => 'gel'],
            ['title' => 'Ointment', 'short_name' => 'oint'],
            ['title' => 'Roll', 'short_name' => 'roll'],
            ['title' => 'Pouch', 'short_name' => 'pouch'],
            ['title' => 'Unit', 'short_name' => 'unit'],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['title' => $unit['title']],
                ['short_name' => $unit['short_name']]
            );
        }
    }
}
