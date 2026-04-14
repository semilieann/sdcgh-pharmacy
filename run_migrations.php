<?php

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Running pending migrations...\n";

// Run all pending migrations
$exitCode = $kernel->call('migrate');

echo "\nMigrations completed with exit code: $exitCode\n";

if ($exitCode === 0) {
    echo "✓ SUCCESS\n";
} else {
    echo "✗ FAILED\n";
}
