<?php

namespace Database\Seeders;

use App\Models\Locations;
use App\Models\Trips;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Trips::create([
            'origin_id' => 1,
            'destination_id' => 2,
            'bus_name' => 'Can Express Bumblebee',
            'departure_time' => '2026-05-10 08:00:00',
            'price' => 250000,
            'available_seats' => 40
        ]);
        Trips::create([
            'origin_id' => 1,
            'destination_id' => 3,
            'bus_name' => 'Can Transformer',
            'departure_time' => '2026-05-10 10:00:00',
            'price' => 275000,
            'available_seats' => 35
        ]);
        Trips::create([
            'origin_id' => 3,
            'destination_id' => 4,
            'bus_name' => 'Can Pariwisata',
            'departure_time' => '2026-05-10 12:00:00',
            'price' => 450000,
            'available_seats' => 30
        ]);
    }
}
