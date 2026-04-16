<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use App\Models\Setting;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StartUpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $user = User::firstOrCreate(
            ['email' => 'admin12@gmail.com'],
            [
                'name' => 'Mr Admin',
                'password' => bcrypt('P@ssw0rd!123'),
                'username' => uniqid()
            ]
        );
        Customer::firstOrCreate([
            'name' => "Walking Customer",
            'phone' => "012345678",
        ]);
        Supplier::firstOrCreate([
            'name' => "Own Supplier",
            'phone' => "012345678",
        ]);
        $role = Role::firstOrCreate(['name' => 'Admin']);
        $user->syncRoles($role);
        $this->call([
            UnitSeeder::class,
            CurrencySeeder::class,
            RolePermissionSeeder::class,
        ]);
    }
}
