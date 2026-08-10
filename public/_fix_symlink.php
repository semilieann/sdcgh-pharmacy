<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $publicStoragePath = public_path('storage');
    $targetPath = storage_path('app/public');

    echo "Public storage: $publicStoragePath\n";
    echo "Target: $targetPath\n";

    // First, sync any files from public/storage to storage/app/public (so we don't lose existing files)
    $syncCount = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($publicStoragePath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
        $relativePath = substr($item->getPathname(), strlen($publicStoragePath) + 1);
        $destPath = $targetPath . '/' . $relativePath;

        if ($item->isDir()) {
            if (!is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
        } else {
            if (!file_exists($destPath)) {
                $dir = dirname($destPath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                copy($item->getPathname(), $destPath);
                $syncCount++;
                echo "Synced: $relativePath\n";
            }
        }
    }
    echo "Synced $syncCount files to storage/app/public\n";

    // Remove the real directory
    $removeDirRecursive = function($dir) use (&$removeDirRecursive) {
        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($items as $item) {
            if ($item->isDir()) {
                rmdir($item->getPathname());
            } else {
                unlink($item->getPathname());
            }
        }
        rmdir($dir);
    };

    $removeDirRecursive($publicStoragePath);
    echo "Removed public/storage directory\n";

    // Create symlink
    symlink($targetPath, $publicStoragePath);
    echo "Created symlink: $publicStoragePath -> $targetPath\n";

    // Verify
    echo "\nVerification:\n";
    echo "Is link: " . (is_link($publicStoragePath) ? 'YES' : 'NO') . "\n";
    echo "Link target: " . (is_link($publicStoragePath) ? readlink($publicStoragePath) : 'N/A') . "\n";

    // Check the recently uploaded medicine image is now accessible
    $testFile = $publicStoragePath . '/media/medicines/1776324591_Neobloc.jpg';
    echo "Neobloc image via public: " . (file_exists($testFile) ? 'YES' : 'NO') . "\n";

    echo "\nDONE\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
