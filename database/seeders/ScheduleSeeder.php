<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Dto\Schedule\DaysOfWeekJsonData;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        User::query()
            ->find(1)
            ->schedules()
            ->create([
                'description' => 'basic schedule',
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'start_time' => '05:00:00',
                'end_time' => '14:00:00',
                'break_start' => '09:00:00',
                'break_end' => '10:00:00',
                'days_of_week' => [
                    DaysOfWeekJsonData::from(['index' => 1]),
                    DaysOfWeekJsonData::from(['index' => 2]),
                    DaysOfWeekJsonData::from(['index' => 3]),
                    DaysOfWeekJsonData::from(['index' => 4]),
                    DaysOfWeekJsonData::from(['index' => 5]),
                    DaysOfWeekJsonData::from(['index' => 6]),
                    DaysOfWeekJsonData::from(['index' => 7]),
                ],
                'auto_confirm' => false,
                'exclude_days_off' => true,
            ]);
        User::query()
            ->find(2)
            ->schedules()
            ->create([
                'description' => 'basic',
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'start_time' => '06:00:00',
                'end_time' => '14:00:00',
                'break_start' => '09:00:00',
                'break_end' => '10:00:00',
                'days_of_week' => [
                    DaysOfWeekJsonData::from(['index' => 2]),
                    DaysOfWeekJsonData::from(['index' => 3]),
                    DaysOfWeekJsonData::from(['index' => 4]),
                    DaysOfWeekJsonData::from(['index' => 5]),
                    DaysOfWeekJsonData::from(['index' => 6]),
                ],
                'auto_confirm' => false,
                'exclude_days_off' => true,
            ]);
    }
}
