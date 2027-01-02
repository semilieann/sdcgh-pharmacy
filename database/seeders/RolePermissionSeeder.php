<?php
 
namespace Database\Seeders;
 
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Permission;

use Spatie\Permission\Models\Role;

use Spatie\Permission\PermissionRegistrar;
 
class RolePermissionSeeder extends Seeder

{

    public function run(): void

    {

        app(PermissionRegistrar::class)->forgetCachedPermissions();
 
        $admin = Role::firstOrCreate([

            'name' => 'Admin',

            'guard_name' => 'web',

        ]);
 
        $cashier = Role::firstOrCreate([

            'name' => 'cashier',

            'guard_name' => 'web',

        ]);
 
        $salesAssociate = Role::firstOrCreate([

            'name' => 'sales_associate',

            'guard_name' => 'web',

        ]);
 
        $adminPermissions = [

            'dashboard_view',
 
            'customer_create',

            'customer_view',

            'customer_update',

            'customer_delete',

            'customer_sales',
 
            'supplier_view',

            'supplier_create',

            'supplier_update',

            'supplier_delete',
 
            'product_create',

            'product_view',

            'product_update',

            'product_delete',

            'product_import',
 
            'brand_create',

            'brand_view',

            'brand_update',

            'brand_delete',
 
            'category_create',

            'category_view',

            'category_update',

            'category_delete',
 
            'unit_create',

            'unit_view',

            'unit_update',

            'unit_delete',
 
            'sale_create',

            'sale_view',

            'sale_update',

            'sale_delete',
 
            'purchase_create',

            'purchase_view',

            'purchase_update',

            'purchase_delete',

            'batch_stock_approve',
 
            'prescriber_create',

            'prescriber_view',

            'prescriber_update',

            'prescriber_delete',
 
            'prescription_create',

            'prescription_view',

            'prescription_update',

            'prescription_delete',

            'appointment_view',
 
            'reports_summary',

            'reports_sales',

            'reports_inventory',
 
            'currency_create',

            'currency_view',

            'currency_update',

            'currency_delete',

            'currency_set_default',
 
            'role_create',

            'role_view',

            'role_update',

            'role_delete',

            'permission_view',
 
            'user_create',

            'user_view',

            'user_update',

            'user_delete',

            'user_suspend',
 
            'website_settings',

            'contact_settings',

            'socials_settings',

            'style_settings',

            'custom_settings',

            'notification_settings',

            'website_status_settings',

            'invoice_settings',

        ];
 
        $cashierPermissions = [

            'dashboard_view',

            'sale_create',

            'sale_view',

            'customer_view',

            'product_create',

            'product_view',

            'product_update',

            'product_delete',

            'product_import',

            'product_purchase',

        ];
 
        $salesPermissions = [

            'sale_create',

            'sale_view',

            'sale_edit',

        ];
 
        foreach ($adminPermissions as $name) {

            $permission = Permission::firstOrCreate([

                'name' => $name,

                'guard_name' => 'web',

            ]);
 
            $admin->givePermissionTo($permission);

        }
 
        foreach ($cashierPermissions as $name) {

            $permission = Permission::firstOrCreate([

                'name' => $name,

                'guard_name' => 'web',

            ]);
 
            $cashier->givePermissionTo($permission);

        }
 
        foreach ($salesPermissions as $name) {

            $permission = Permission::firstOrCreate([

                'name' => $name,

                'guard_name' => 'web',

            ]);
 
            $salesAssociate->givePermissionTo($permission);

        }
 
        app(PermissionRegistrar::class)->forgetCachedPermissions();

    }

}
 