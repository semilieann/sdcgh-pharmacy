<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Now we can use Laravel
use Illuminate\Support\Facades\DB;

$count = DB::table('medicines')->count();
echo "Total medicines: " . $count . "\n";

if ($count > 0) {
    $medicines = DB::table('medicines')->orderBy('name')->limit(5)->get();
    echo "\nFirst 5 medicines:\n";
    foreach($medicines as $m) {
        echo $m->id . " - " . $m->name . " (status: " . $m->status . ")\n";
    }
}
?>
