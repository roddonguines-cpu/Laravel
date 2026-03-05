<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'description' => 'Has all privileges']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'description' => 'Can manage equipment and employees']);
        $employeeRole = Role::firstOrCreate(['name' => 'Employee', 'description' => 'Can view and request equipment']);

        // Create Users
        User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin User',
                'password' => Hash::make('password123'),
                'role_id' => $superAdminRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password12345'),
                'role_id' => $adminRole->id,
            ]
        );
    }
}
