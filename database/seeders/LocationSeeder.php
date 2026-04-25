<?php

namespace Database\Seeders;

use App\Models\Locations;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ['city_name' => 'Semarang'],
            ['city_name' => 'Jakarta'],
            ['city_name' => 'Bandung'],
            ['city_name' => 'Surabaya'],
        ];

        foreach ($cities as $city) {
            Locations::create($city);
        }
    }
}
