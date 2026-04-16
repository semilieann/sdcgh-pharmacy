<?php
// Temporary script to update admin credentials - DELETE AFTER USE
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

// Create new admin
$newAdmin = User::firstOrCreate(
    ['email' => 'admin12@gmail.com'],
    [
        'name' => 'Mr Admin',
        'password' => Hash::make('P@ssw0rd!123'),
        'username' => uniqid()
    ]
);
$role = Role::firstOrCreate(['name' => 'Admin']);
$newAdmin->syncRoles($role);
echo "New admin created: admin12@gmail.com\n";

// Remove old admin
$oldAdmin = User::where('email', 'demo@qtecsolution.net')->first();
if ($oldAdmin) {
    $oldAdmin->delete();
    echo "Old admin removed: demo@qtecsolution.net\n";
} else {
    echo "Old admin not found (already removed)\n";
}

echo "DONE - DELETE THIS FILE NOW\n";
