<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Roles banao
        $roles = [
            'super_admin',
            'seller',
            'buyer',
            'supplier',
            'delivery_boy',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'api']);
        }

        // Permissions banao
        $permissions = [
            // Seller permissions
            'manage-products',
            'manage-orders',
            'manage-delivery-boys',
            'manage-suppliers',
            'view-seller-reports',
            'request-withdrawal',

            // Buyer permissions
            'place-orders',
            'manage-subscriptions',
            'submit-damage-report',

            // Admin permissions
            'approve-sellers',
            'manage-platform',
            'view-all-reports',
            'manage-subscriptions-plans',

            // Supplier permissions
            'manage-supply-orders',
            'view-invoices',

            // Delivery boy permissions
            'view-assignments',
            'update-delivery-status',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'api']);
        }

        // Roles ko permissions assign karo
        Role::findByName('super_admin', 'api')->givePermissionTo([
            'approve-sellers','manage-platform',
            'view-all-reports','manage-subscriptions-plans',
        ]);

        Role::findByName('seller', 'api')->givePermissionTo([
            'manage-products','manage-orders','manage-delivery-boys',
            'manage-suppliers','view-seller-reports','request-withdrawal',
        ]);

        Role::findByName('buyer', 'api')->givePermissionTo([
            'place-orders','manage-subscriptions','submit-damage-report',
        ]);

        Role::findByName('supplier', 'api')->givePermissionTo([
            'manage-supply-orders','view-invoices',
        ]);

        Role::findByName('delivery_boy', 'api')->givePermissionTo([
            'view-assignments','update-delivery-status',
        ]);
    }
}