<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $publicStoragePath = public_path('storage');
    $targetPath = storage_path('app/public');

    // Recreate public/storage as a real directory
    if (!is_dir($publicStoragePath)) {
        mkdir($publicStoragePath, 0755, true);
        echo "Recreated public/storage directory\n";
    }

    // Copy ALL files from storage/app/public/ to public/storage/
    $syncCount = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($targetPath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
        $relativePath = substr($item->getPathname(), strlen($targetPath) + 1);
        $destPath = $publicStoragePath . '/' . $relativePath;

        if ($item->isDir()) {
            if (!is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
        } else {
            $dir = dirname($destPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            copy($item->getPathname(), $destPath);
            $syncCount++;
        }
    }
    echo "Copied $syncCount files from storage/app/public to public/storage\n";

    // Verify
    $neoblocPublic = $publicStoragePath . '/media/medicines/1776324591_Neobloc.jpg';
    echo "Neobloc image accessible: " . (file_exists($neoblocPublic) ? 'YES' : 'NO') . "\n";

    // List what we have now
    if (is_dir($publicStoragePath . '/media/medicines')) {
        $files = scandir($publicStoragePath . '/media/medicines');
        $files = array_diff($files, ['.', '..']);
        echo "Medicine images in public/storage: " . count($files) . "\n";
    }
    if (is_dir($publicStoragePath . '/doctors')) {
        $files = scandir($publicStoragePath . '/doctors');
        $files = array_diff($files, ['.', '..']);
        echo "Doctor images in public/storage: " . count($files) . "\n";
    }

    echo "\nDONE\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
