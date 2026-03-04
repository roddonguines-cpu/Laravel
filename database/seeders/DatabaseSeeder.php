<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Employee;
use App\Models\Equipment;
use App\Models\RequestItem;
use App\Models\ActivityLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Roles
        $adminRole = Role::create(['name' => 'Super Admin', 'description' => 'Full system access']);
        $managerRole = Role::create(['name' => 'Manager', 'description' => 'Manage inventory and employees']);
        $userRole = Role::create(['name' => 'User', 'description' => 'Regular employee access']);

        // Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        // Employees
        $emp1 = Employee::create(['name' => 'John Doe', 'email' => 'john@example.com', 'position' => 'Developer', 'department' => 'IT', 'status' => 'active']);
        $emp2 = Employee::create(['name' => 'Jane Smith', 'email' => 'jane@example.com', 'position' => 'Designer', 'department' => 'Creative', 'status' => 'active']);
        $emp3 = Employee::create(['name' => 'Bob Johnson', 'email' => 'bob@example.com', 'position' => 'HR Manager', 'department' => 'HR', 'status' => 'active']);

        // Equipment
        $eq1 = Equipment::create(['name' => 'MacBook Pro 16"', 'category' => 'Laptop', 'serial_number' => 'MBP16001', 'status' => 'assigned']);
        $eq2 = Equipment::create(['name' => 'Dell XPS 15', 'category' => 'Laptop', 'serial_number' => 'DXPS15002', 'status' => 'available']);
        $eq3 = Equipment::create(['name' => 'LG UltraWide Monitor', 'category' => 'Peripheral', 'serial_number' => 'LG34001', 'status' => 'available']);
        $eq4 = Equipment::create(['name' => 'Mechanical Keyboard', 'category' => 'Peripheral', 'serial_number' => 'KB001', 'status' => 'archived']);

        // Requests
        RequestItem::create(['employee_id' => $emp1->id, 'equipment_id' => $eq1->id, 'type' => 'request', 'status' => 'approved', 'reason' => 'Work laptop']);
        RequestItem::create(['employee_id' => $emp2->id, 'equipment_id' => $eq2->id, 'type' => 'request', 'status' => 'pending', 'reason' => 'Need a powerful laptop']);
        RequestItem::create(['employee_id' => $emp3->id, 'equipment_id' => $eq3->id, 'type' => 'request', 'status' => 'pending', 'reason' => 'Secondary monitor']);

        // Activity Logs
        ActivityLog::create(['user_id' => $admin->id, 'action' => 'LOGIN', 'description' => 'Admin logged into the system']);
        ActivityLog::create(['user_id' => $admin->id, 'action' => 'UPDATE', 'description' => 'Admin updated equipment status for MBP16001']);
    }
}
