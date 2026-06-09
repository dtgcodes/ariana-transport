<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $modules = [
            'customers', 'drivers', 'fleet_vehicles',
            'export_jobs', 'import_jobs', 'vehicle_transport_jobs', 'recovery_jobs',
            'invoices', 'payments', 'receipts', 'documents',
            'maintenance', 'reports', 'users', 'roles',
        ];

        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "$action $module"]);
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $opsManager = Role::firstOrCreate(['name' => 'operations_manager']);
        $opsManager->givePermissionTo(Permission::whereNotIn('name', ['delete users','delete roles','create roles','edit roles','delete roles'])->get());

        $dispatcher = Role::firstOrCreate(['name' => 'dispatcher']);
        $dispatcher->givePermissionTo([
            'view customers', 'view drivers', 'view fleet_vehicles',
            'view export_jobs', 'create export_jobs', 'edit export_jobs',
            'view import_jobs', 'create import_jobs', 'edit import_jobs',
            'view vehicle_transport_jobs', 'create vehicle_transport_jobs', 'edit vehicle_transport_jobs',
            'view recovery_jobs', 'create recovery_jobs', 'edit recovery_jobs',
            'view documents', 'create documents',
        ]);

        $accountant = Role::firstOrCreate(['name' => 'accountant']);
        $accountant->givePermissionTo([
            'view customers', 'view invoices', 'create invoices', 'edit invoices',
            'view payments', 'create payments', 'edit payments',
            'view receipts', 'create receipts', 'edit receipts',
            'view reports',
            'view export_jobs', 'view import_jobs', 'view vehicle_transport_jobs', 'view recovery_jobs',
        ]);

        $dataEntry = Role::firstOrCreate(['name' => 'data_entry']);
        $dataEntry->givePermissionTo([
            'view customers', 'create customers', 'edit customers',
            'view drivers', 'create drivers', 'edit drivers',
            'view fleet_vehicles', 'create fleet_vehicles', 'edit fleet_vehicles',
            'view export_jobs', 'create export_jobs', 'edit export_jobs',
            'view import_jobs', 'create import_jobs', 'edit import_jobs',
            'view vehicle_transport_jobs', 'create vehicle_transport_jobs', 'edit vehicle_transport_jobs',
            'view recovery_jobs', 'create recovery_jobs', 'edit recovery_jobs',
            'view documents', 'create documents',
        ]);

        // Create super admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@arianatransport.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('Admin@2026'),
            ]
        );
        $admin->assignRole('super_admin');
    }
}
