<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions by group
        $permissions = [
            // User Management
            ['name' => 'users.view', 'display_name' => 'View Users', 'group' => 'users'],
            ['name' => 'users.create', 'display_name' => 'Create Users', 'group' => 'users'],
            ['name' => 'users.edit', 'display_name' => 'Edit Users', 'group' => 'users'],
            ['name' => 'users.delete', 'display_name' => 'Delete Users', 'group' => 'users'],
            ['name' => 'users.manage_roles', 'display_name' => 'Manage User Roles', 'group' => 'users'],
            
            // Admin Management
            ['name' => 'admins.view', 'display_name' => 'View Admins', 'group' => 'admins'],
            ['name' => 'admins.create', 'display_name' => 'Create Admins', 'group' => 'admins'],
            ['name' => 'admins.edit', 'display_name' => 'Edit Admins', 'group' => 'admins'],
            ['name' => 'admins.delete', 'display_name' => 'Delete Admins', 'group' => 'admins'],
            
            // Applications
            ['name' => 'applications.view', 'display_name' => 'View Applications', 'group' => 'applications'],
            ['name' => 'applications.create', 'display_name' => 'Create Applications', 'group' => 'applications'],
            ['name' => 'applications.edit', 'display_name' => 'Edit Applications', 'group' => 'applications'],
            ['name' => 'applications.process', 'display_name' => 'Process Applications', 'group' => 'applications'],
            ['name' => 'applications.approve', 'display_name' => 'Approve Applications', 'group' => 'applications'],
            
            // Billing
            ['name' => 'billing.view', 'display_name' => 'View Billing', 'group' => 'billing'],
            ['name' => 'billing.create', 'display_name' => 'Create Invoices', 'group' => 'billing'],
            ['name' => 'billing.edit', 'display_name' => 'Edit Invoices', 'group' => 'billing'],
            ['name' => 'billing.process_payments', 'display_name' => 'Process Payments', 'group' => 'billing'],
            
            // Accessories
            ['name' => 'accessories.view', 'display_name' => 'View Accessories', 'group' => 'accessories'],
            ['name' => 'accessories.create', 'display_name' => 'Create Accessories', 'group' => 'accessories'],
            ['name' => 'accessories.edit', 'display_name' => 'Edit Accessories', 'group' => 'accessories'],
            ['name' => 'accessories.manage_inventory', 'display_name' => 'Manage Inventory', 'group' => 'accessories'],
            
            // Reports
            ['name' => 'reports.view', 'display_name' => 'View Reports', 'group' => 'reports'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'group' => 'reports'],
            ['name' => 'reports.analytics', 'display_name' => 'View Analytics', 'group' => 'reports'],
            
            // Settings
            ['name' => 'settings.view', 'display_name' => 'View Settings', 'group' => 'settings'],
            ['name' => 'settings.edit', 'display_name' => 'Edit Settings', 'group' => 'settings'],
            ['name' => 'settings.system', 'display_name' => 'System Configuration', 'group' => 'settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create roles with their permissions
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrator',
                'description' => 'Full system access with all permissions',
                'permissions' => Permission::all()->pluck('name')->toArray(),
            ],
            [
                'name' => 'partner',
                'display_name' => 'Partner',
                'description' => 'Full system access except deleting super admin',
                'permissions' => Permission::all()->pluck('name')->toArray(),
            ],
            [
                'name' => 'admin_state',
                'display_name' => 'State Admin',
                'description' => 'Administrator with state-level access',
                'permissions' => [
                    'users.view', 'users.create', 'users.edit',
                    'applications.view', 'applications.edit', 'applications.process',
                    'billing.view',
                    'accessories.view',
                    'reports.view', 'reports.export',
                ],
            ],
            [
                'name' => 'admin_district',
                'display_name' => 'District Admin',
                'description' => 'Administrator with district-level access',
                'permissions' => [
                    'users.view', 'users.create', 'users.edit',
                    'applications.view', 'applications.edit', 'applications.process',
                    'billing.view',
                    'accessories.view',
                    'reports.view', 'reports.export',
                ],
            ],
            [
                'name' => 'document_processor',
                'display_name' => 'Document Processor',
                'description' => 'Processes and verifies customer documents',
                'permissions' => [
                    'applications.view', 'applications.process', 'applications.approve',
                ],
            ],
            [
                'name' => 'billing_manager',
                'display_name' => 'Billing Manager',
                'description' => 'Manages invoices and payments',
                'permissions' => [
                    'billing.view', 'billing.create', 'billing.edit', 'billing.process_payments',
                    'reports.view',
                ],
            ],
            [
                'name' => 'accessories_manager',
                'display_name' => 'Accessories Manager',
                'description' => 'Manages accessories inventory',
                'permissions' => [
                    'accessories.view', 'accessories.create', 'accessories.edit', 'accessories.manage_inventory',
                    'reports.view',
                ],
            ],
            [
                'name' => 'customer',
                'display_name' => 'Customer',
                'description' => 'End user customer',
                'permissions' => [
                    'applications.view', 'applications.create',
                    'billing.view',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $permissions = $roleData['permissions'];
            unset($roleData['permissions']);
            
            $role = Role::create($roleData);
            
            $permissionIds = Permission::whereIn('name', $permissions)->pluck('id');
            $role->permissions()->attach($permissionIds);
        }
    }
}
