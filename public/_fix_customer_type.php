<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Check current enum values
    $col = DB::select("SHOW COLUMNS FROM customers WHERE Field = 'customer_type'");
    echo "Current column type: " . $col[0]->Type . "\n";

    // Check current data
    $data = DB::select("SELECT id, name, customer_type FROM customers");
    foreach ($data as $row) {
        echo "  Customer #{$row->id}: {$row->name} => '{$row->customer_type}'\n";
    }

    // Step 1: Alter column to include BOTH old and new values
    DB::statement("ALTER TABLE customers MODIFY COLUMN customer_type ENUM('in-patient', 'out-patient', 'retail', 'inpatient', 'outpatient') DEFAULT 'retail'");
    echo "Step 1: Column expanded to include all values\n";

    // Step 2: Convert old values to new values
    DB::statement("UPDATE customers SET customer_type = 'outpatient' WHERE customer_type = 'out-patient'");
    DB::statement("UPDATE customers SET customer_type = 'inpatient' WHERE customer_type = 'in-patient'");
    echo "Step 2: Data migrated\n";

    // Step 3: Alter column to only new values
    DB::statement("ALTER TABLE customers MODIFY COLUMN customer_type ENUM('retail', 'inpatient', 'outpatient') DEFAULT 'retail'");

    // Verify
    $col = DB::select("SHOW COLUMNS FROM customers WHERE Field = 'customer_type'");
    echo "\nUpdated column type: " . $col[0]->Type . "\n";

    $data = DB::select("SELECT id, name, customer_type FROM customers");
    foreach ($data as $row) {
        echo "  Customer #{$row->id}: {$row->name} => '{$row->customer_type}'\n";
    }

    echo "\nDONE\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n";
}
