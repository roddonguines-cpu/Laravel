<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Equipment::firstOrCreate(
            ['serial_number' => 'DXPS15-001'],
            [
                'name' => 'Dell XPS 15',
                'category' => 'Laptops',
                'status' => 'available'
            ]
        );

        \App\Models\Equipment::firstOrCreate(
            ['serial_number' => 'MBP16-002'],
            [
                'name' => 'MacBook Pro 16"',
                'category' => 'Laptops',
                'status' => 'available'
            ]
        );

        \App\Models\Equipment::firstOrCreate(
            ['serial_number' => 'LMX3-003'],
            [
                'name' => 'Logitech MX Master 3',
                'category' => 'Peripherals',
                'status' => 'available'
            ]
        );

        \App\Models\Equipment::firstOrCreate(
            ['serial_number' => 'DU27-004'],
            [
                'name' => 'Dell UltraSharp 27"',
                'category' => 'Monitors',
                'status' => 'assigned' // Just to make sure filtering works
            ]
        );
    }
}
