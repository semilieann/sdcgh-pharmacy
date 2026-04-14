<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$medicines = App\Models\Medicine::with('brand')->take(10)->get();
foreach ($medicines as $m) {
    $generic = $m->brand ? $m->brand->generic_name : 'NO BRAND';
    echo $m->id . ' | ' . $m->name . ' | brand_id:' . $m->brand_id . ' | generic:' . $generic . "\n";
}
echo "\nTotal medicines: " . App\Models\Medicine::count() . "\n";
echo "Medicines with brand_id: " . App\Models\Medicine::whereNotNull('brand_id')->count() . "\n";
echo "Medicines with brand_id=0 or null: " . App\Models\Medicine::where(function($q){ $q->whereNull('brand_id')->orWhere('brand_id', 0); })->count() . "\n";
