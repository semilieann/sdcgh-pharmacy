<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check prescribers
$prescribers = \App\Models\Prescriber::all();
echo "=== PRESCRIBERS ({$prescribers->count()}) ===\n";
foreach ($prescribers as $p) {
    echo "ID:{$p->id} Name:{$p->name} Image:{$p->image}\n";
}

// Check medicines with images
$medicines = \App\Models\Medicine::whereNotNull('image')->take(5)->get();
echo "\n=== MEDICINES WITH IMAGES ({$medicines->count()}) ===\n";
foreach ($medicines as $m) {
    echo "ID:{$m->id} Name:{$m->name} Image:{$m->image}\n";
}

// Check medicines without images
$noImg = \App\Models\Medicine::whereNull('image')->orWhere('image', '')->count();
echo "\nMedicines without image: {$noImg}\n";
echo "Total medicines: " . \App\Models\Medicine::count() . "\n";

echo "\nDONE\n";
