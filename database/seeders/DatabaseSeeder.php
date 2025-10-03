<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CitySeeder::class,
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            ScheduleSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}
