<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Medicine;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

try {
    // Get existing medicine images
    $imgDir = public_path('storage/media/medicines');
    $images = [];
    if (File::isDirectory($imgDir)) {
        $images = collect(File::files($imgDir))->map(fn($f) => $f->getFilename())->values()->all();
    }

    echo "Available medicine images: " . count($images) . "\n";
    foreach ($images as $img) {
        echo "  - $img\n";
    }

    if (count($images) === 0) {
        echo "No images available to assign.\n";
        exit;
    }

    // Get medicines without images
    $medicines = Medicine::whereNull('image')->orWhere('image', '')->get();
    echo "\nMedicines without images: " . $medicines->count() . "\n";

    $assigned = 0;
    foreach ($medicines as $i => $medicine) {
        $img = $images[$i % count($images)];
        $medicine->image = 'media/medicines/' . $img;
        $medicine->save();
        $assigned++;
    }

    echo "Assigned images to $assigned medicines\n";
    echo "Medicines with images now: " . Medicine::whereNotNull('image')->where('image', '!=', '')->count() . "\n";
    echo "DONE\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n";
}
