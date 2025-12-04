<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, modify the ENUM column to include new values
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('super_admin','partner','admin','admin_state','admin_district','document_processor','billing_manager','accessories_manager','customer') NOT NULL DEFAULT 'customer'");

        // Update users with 'admin' role to 'admin_state'
        DB::table('users')
            ->where('role', 'admin')
            ->update(['role' => 'admin_state']);

        // Remove 'admin' from ENUM since it's no longer used
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('super_admin','partner','admin_state','admin_district','document_processor','billing_manager','accessories_manager','customer') NOT NULL DEFAULT 'customer'");

        // Rename 'admin' role to 'admin_state' in roles table
        DB::table('roles')
            ->where('name', 'admin')
            ->update([
                'name' => 'admin_state',
                'display_name' => 'State Admin',
                'description' => 'Administrator with state-level access',
                'updated_at' => now(),
            ]);

        // Create 'admin_district' role
        DB::table('roles')->insert([
            'name' => 'admin_district',
            'display_name' => 'District Admin',
            'description' => 'Administrator with district-level access',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Get the admin_state role permissions and assign same to admin_district
        $adminStateRole = DB::table('roles')->where('name', 'admin_state')->first();
        $adminDistrictRole = DB::table('roles')->where('name', 'admin_district')->first();

        if ($adminStateRole && $adminDistrictRole) {
            $permissions = DB::table('role_permissions')
                ->where('role_id', $adminStateRole->id)
                ->pluck('permission_id');

            foreach ($permissions as $permissionId) {
                DB::table('role_permissions')->insert([
                    'role_id' => $adminDistrictRole->id,
                    'permission_id' => $permissionId,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add 'admin' back to ENUM
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('super_admin','partner','admin','admin_state','admin_district','document_processor','billing_manager','accessories_manager','customer') NOT NULL DEFAULT 'customer'");

        // Update users with 'admin_state' role back to 'admin'
        DB::table('users')
            ->where('role', 'admin_state')
            ->update(['role' => 'admin']);

        // Remove new values from ENUM
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('super_admin','partner','admin','document_processor','billing_manager','accessories_manager','customer') NOT NULL DEFAULT 'customer'");

        // Delete admin_district role permissions
        $adminDistrictRole = DB::table('roles')->where('name', 'admin_district')->first();
        if ($adminDistrictRole) {
            DB::table('role_permissions')->where('role_id', $adminDistrictRole->id)->delete();
            DB::table('roles')->where('name', 'admin_district')->delete();
        }

        // Rename 'admin_state' back to 'admin'
        DB::table('roles')
            ->where('name', 'admin_state')
            ->update([
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Administrator with team management access',
                'updated_at' => now(),
            ]);
    }
};
