<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
echo implode(', ', Illuminate\Support\Facades\Schema::getColumnListing('pos_carts'));
echo "\n";
// Check a cart item JSON
$cart = App\Models\PosCart::with('medicine')->first();
if ($cart) {
    echo json_encode($cart->toArray(), JSON_PRETTY_PRINT);
}
