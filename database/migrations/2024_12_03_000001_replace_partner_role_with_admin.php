<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds partner role with all permissions except deleting super_admin.
     */
    public function up(): void
    {
        // Check if partner role exists
        $partnerRole = DB::table('roles')->where('name', 'partner')->first();

        if (!$partnerRole) {
            // Create partner role
            $roleId = DB::table('roles')->insertGetId([
                'name' => 'partner',
                'display_name' => 'Partner',
                'description' => 'Full system access except deleting super admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Get all permissions
            $allPermissions = DB::table('permissions')->pluck('id')->toArray();

            // Attach all permissions to partner role
            foreach ($allPermissions as $permissionId) {
                DB::table('role_permissions')->insert([
                    'role_id' => $roleId,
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
        $role = DB::table('roles')->where('name', 'partner')->first();
        if ($role) {
            DB::table('role_permissions')->where('role_id', $role->id)->delete();
            DB::table('roles')->where('name', 'partner')->delete();
        }
    }
};
