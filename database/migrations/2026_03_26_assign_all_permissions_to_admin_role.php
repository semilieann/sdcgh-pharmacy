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
        // All permissions that exist in the system
        $allPermissions = [
            // dashboard
            'dashboard_view',
            // customer
            'customer_create',
            'customer_view',
            'customer_update',
            'customer_delete',
            'customer_sales',
            // supplier
            'supplier_view',
            'supplier_create',
            'supplier_update',
            'supplier_delete',
            // product
            'product_create',
            'product_view',
            'product_update',
            'product_delete',
            'product_import',
            // brand
            'brand_create',
            'brand_view',
            'brand_update',
            'brand_delete',
            // category
            'category_create',
            'category_view',
            'category_update',
            'category_delete',
            // unit
            'unit_create',
            'unit_view',
            'unit_update',
            'unit_delete',
            // sale
            'sale_create',
            'sale_view',
            'sale_update',
            'sale_delete',
            // purchase
            'purchase_create',
            'purchase_view',
            'purchase_update',
            'purchase_delete',
            // reports
            'reports_summary',
            'reports_sales',
            'reports_inventory',
            // currency
            'currency_create',
            'currency_view',
            'currency_update',
            'currency_delete',
            'currency_set_default',
            // role
            'role_create',
            'role_view',
            'role_update',
            'role_delete',
            'permission_view',
            // user
            'user_create',
            'user_view',
            'user_update',
            'user_delete',
            'user_suspend',
            // setting
            'website_settings',
            'contact_settings',
            'socials_settings',
            'style_settings',
            'custom_settings',
            'notification_settings',
            'website_status_settings',
            'invoice_settings',
        ];

        // Get or create Admin role
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);

        // Create all permissions if they don't exist and assign to Admin
        foreach ($allPermissions as $permissionName) {
            $permission = Permission::firstOrCreate(['name' => $permissionName]);
            // Only assign if not already assigned (avoid duplicates)
            if (!$adminRole->hasPermissionTo($permission)) {
                $adminRole->givePermissionTo($permission);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove all permissions from Admin role on rollback
        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole) {
            $adminRole->revokePermissions($adminRole->permissions);
        }
    }
};
