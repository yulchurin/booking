<?php

namespace Database\Seeders;

use Exception;
use Faker\Factory;
use App\Models\User;
use App\Models\Service;
use App\Models\Schedule;
use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Carbon\CarbonPeriodImmutable;
use App\Services\Booking\TimeZonesConversions;

class AppointmentSeeder extends Seeder
{
    /**
     * @throws Exception
     */
    public function run(): void
    {
        $faker = Factory::create();
        $vendor = User::query()->find(1);

        /** @var Schedule $schedule */
        $schedule = $vendor->schedules()->first();
        $period = CarbonPeriodImmutable::create($schedule->start_date, $schedule->end_date, '1 day');

        $minHour = $schedule->start_time;
        $maxHour = $schedule->end_time;

        [$minHour, $minMin] = TimeZonesConversions::getHourMinuteFromTimeString($minHour);
        [$maxHour, $maxMin] = TimeZonesConversions::getHourMinuteFromTimeString($maxHour);

        $services = $vendor->services()->get()->keyBy('id');
        $serviceIds = $services->pluck('id')->toArray();

        /** @var CarbonImmutable $date */
        foreach ($period as $date) {
            if ($faker->boolean()) {
                continue;
            }

            /** @var Service $service */
            $service = $services->get($faker->numberBetween(min($serviceIds), max($serviceIds)));
            $hour = $faker->numberBetween($minHour, $maxHour);
            $start = $date->setHour($hour)->setMinute(0)->setSecond(0);

            Appointment::query()->create([
                'start_time' => $start,
                'end_time' => $start->addMinutes($service->duration),
                'vendor_id' => $vendor->id,
                'client_id' => 3,
                'service_id' => $service->id,
            ]);
        }
    }
}
