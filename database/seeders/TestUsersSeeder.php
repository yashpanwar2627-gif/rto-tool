<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Seed test users for all roles.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_SUPER_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543210',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'State Admin',
                'email' => 'stateadmin@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_ADMIN_STATE,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543211',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'District Admin',
                'email' => 'districtadmin@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_ADMIN_DISTRICT,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543212',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Document Processor',
                'email' => 'processor@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_DOCUMENT_PROCESSOR,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543213',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Billing Manager',
                'email' => 'billing@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_BILLING_MANAGER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543214',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Accessories Manager',
                'email' => 'accessories@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_ACCESSORIES_MANAGER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543215',
                'email_verified_at' => now(),
            ],
            // Accessory Section Roles
            [
                'name' => 'Fitness Section',
                'email' => 'fitness@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_SECTION_FITNESS,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543217',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'GPS Section',
                'email' => 'gps@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_SECTION_GPS,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543218',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Speed Cam Section',
                'email' => 'speedcam@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_SECTION_SPEED_CAM,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543219',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Reflective Tape Section',
                'email' => 'reflectivetape@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_SECTION_REFLECTIVE_TAPE,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543220',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Fire Cylinder Section',
                'email' => 'firecylinder@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_SECTION_FIRE_CYLINDER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543221',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'First Aid Section',
                'email' => 'firstaid@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_SECTION_FIRST_AID,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543222',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Customer User',
                'email' => 'customer@rtotool.com',
                'password' => Hash::make('Password@123'),
                'role' => User::ROLE_CUSTOMER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '9876543216',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }

        $this->command->info('Test users created successfully!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            collect($users)->map(fn($u) => [$u['role'], $u['email'], 'Password@123'])->toArray()
        );
    }
}
