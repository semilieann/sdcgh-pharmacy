<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Flu, Cold and Sore Throat',
            'Pain Relief',
            'Eye Care',
            'Hypertension',
            'Diabetes',
            'First Aid and Medical Supplies',
            'Vitamins and Supplements',
            'Beauty Supplements',
            'Sexual Wellness',
            'Milk, Diet and Fitness',
            'Scalp and Skin',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['status' => true]
            );
        }
    }
}
