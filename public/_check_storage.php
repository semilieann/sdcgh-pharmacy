<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Medicine;

// Check symlink
$symlinkPath = public_path('storage');
echo "Symlink path: $symlinkPath\n";
echo "Is link: " . (is_link($symlinkPath) ? 'YES' : 'NO') . "\n";
echo "Is dir: " . (is_dir($symlinkPath) ? 'YES' : 'NO') . "\n";
if (is_link($symlinkPath)) {
    echo "Link target: " . readlink($symlinkPath) . "\n";
}

// Check storage/app/public/media/medicines
$storageDir = storage_path('app/public/media/medicines');
echo "\nStorage dir: $storageDir\n";
echo "Exists: " . (is_dir($storageDir) ? 'YES' : 'NO') . "\n";
if (is_dir($storageDir)) {
    $files = scandir($storageDir);
    $files = array_diff($files, ['.', '..']);
    echo "Files in storage/app/public/media/medicines: " . count($files) . "\n";
    foreach (array_slice($files, 0, 10) as $f) {
        echo "  - $f\n";
    }
}

// Check public/storage/media/medicines
$publicDir = public_path('storage/media/medicines');
echo "\nPublic dir: $publicDir\n";
echo "Exists: " . (is_dir($publicDir) ? 'YES' : 'NO') . "\n";
if (is_dir($publicDir)) {
    $files = scandir($publicDir);
    $files = array_diff($files, ['.', '..']);
    echo "Files in public/storage/media/medicines: " . count($files) . "\n";
    foreach (array_slice($files, 0, 10) as $f) {
        echo "  - $f\n";
    }
}

// Check a recently updated medicine
$recent = Medicine::whereNotNull('image')->orderBy('updated_at', 'desc')->first();
if ($recent) {
    echo "\nMost recently updated medicine with image:\n";
    echo "  ID: {$recent->id}, Name: {$recent->name}\n";
    echo "  Image: {$recent->image}\n";
    echo "  Updated: {$recent->updated_at}\n";
    $fullPath = storage_path('app/public/' . $recent->image);
    echo "  Storage file exists: " . (file_exists($fullPath) ? 'YES' : 'NO') . "\n";
    $publicPath = public_path('storage/' . $recent->image);
    echo "  Public file exists: " . (file_exists($publicPath) ? 'YES' : 'NO') . "\n";
}

echo "\nDONE\n";
