<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create dashboard_view permission if it doesn't exist
        $permission = Permission::firstOrCreate(['name' => 'dashboard_view']);
        
        // Get cashier role
        $cashierRole = Role::where('name', 'cashier')->first();
        
        // Assign permission to cashier role if role exists
        if ($cashierRole) {
            $cashierRole->givePermissionTo($permission);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove dashboard_view permission from cashier role
        $permission = Permission::where('name', 'dashboard_view')->first();
        $cashierRole = Role::where('name', 'cashier')->first();
        
        if ($cashierRole && $permission) {
            $cashierRole->revokePermissionTo($permission);
        }
    }
};
