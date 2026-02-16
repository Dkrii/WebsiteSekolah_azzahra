<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed admin login users.
     */
    public function run(): void
    {
        $superAdminRole = Role::query()->firstOrCreate(
            ['name' => 'super_admin'],
            [
                'label' => 'Super Admin',
                'permissions' => ['*'],
            ]
        );

        $adminRole = Role::query()->firstOrCreate(
            ['name' => 'admin'],
            [
                'label' => 'Admin',
                'permissions' => ['cms.manage', 'content.manage'],
            ]
        );

        Role::query()->firstOrCreate(
            ['name' => 'editor'],
            [
                'label' => 'Editor',
                'permissions' => ['content.manage'],
            ]
        );

        // NOTE:
        // Use firstOrCreate so repeated seeding does not reset existing admin credentials.
        // Existing admin users keep their current password and profile data.
        User::query()->firstOrCreate(
            ['email' => env('SUPER_ADMIN_EMAIL', 'superadmin@sekolah.local')],
            [
                'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
                'role_id' => $superAdminRole->id,
                'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', 'Admin123!')),
                'email_verified_at' => now(),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@sekolah.local')],
            [
                'name' => env('ADMIN_NAME', 'Admin Sekolah'),
                'role_id' => $adminRole->id,
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin123!')),
                'email_verified_at' => now(),
            ]
        );
    }
}
