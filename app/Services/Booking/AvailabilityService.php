<?php

namespace App\Services\Booking;

use Exception;
use App\Models\User;
use App\Enums\Status;
use App\Models\Service;
use App\Models\Schedule;
use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Mactape\IsDayOff\IsDayOff;
use Illuminate\Support\Collection;
use App\Contracts\AvailabilityContract;

readonly class AvailabilityService implements AvailabilityContract
{
    /**
     * @throws Exception
     */
    public function available(Service $service, CarbonInterface $start): bool
    {
        $service->loadMissing('user');
        $vendor = $service->user;

        $applicationTimeStart = $start;
        $applicationTimeEnd = $start->addMinutes($service->duration);

        /** @var Schedule|null $schedule */
        $schedule = $vendor
            ->schedules()
            ->with('exceptions')
            ->where('start_date', '<=', $applicationTimeStart)
            ->where('end_date', '>=', $applicationTimeEnd)
            ->first();

        if ($schedule === null) {
            return false;
        }

        if ($schedule->hasExceptionOn($applicationTimeStart, $applicationTimeEnd)) {
            return false;
        }

        $hasConflicts = $vendor
            ->appointmentsAsVendor()
            ->whereIn('status', Status::unavailableToBook())
            ->where('start_time', '<', $applicationTimeEnd)
            ->where('end_time', '>', $applicationTimeStart)
            ->exists();

        if ($hasConflicts) {
            return false;
        }

        return true;
    }

    /**
     * @throws Exception
     */
    public function availableForClient(Service $service, CarbonInterface $start, User $client): bool
    {
        $service->loadMissing('user');
        $vendor = $service->user;

        $start = CarbonImmutable::parse($start);
        $end = $start->addMinutes($service->duration);

        return $vendor
            ->appointmentsAsVendor()
            ->where('client_id', $client->id)
            ->where(function ($query) use ($start, $end) {
                $query->where(function ($q) use ($start, $end) {
                    $q
                        ->where('start_time', '<', $end)
                        ->where('end_time', '>', $start);
                });
            })
            ->doesntExist();
    }

    /**
     * @deprecated all slots now calculated on front end
     * @throws Exception
     */
    public function getAvailableSlots(
        Service $service,
        string $date,
        int $quant = 15,
    ): array {
        $date = TimeZonesConversions::setDateInAppTimezone($date);

        $service->loadMissing('user');
        $vendor = $service->user;

        /** @var Schedule|null $schedule */
        $schedule = $vendor
            ->schedules()
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->first();

        if ($schedule === null) {
            return [];
        }

        if ($schedule->exclude_days_off && IsDayOff::check($date)) {
            return [];
        }

        /** @var Collection<Appointment> $appointments */
        $appointments = $vendor->appointments()
            ->whereIn('status', Status::unavailableToBook())
            ->whereDate('start_time', $date)
            ->orderBy('start_time')
            ->get();

        $availableSlots = [];

        [$hour, $minute] = TimeZonesConversions::getHourMinuteFromTimeString($schedule->start_time);

        $slot = $date->setTime(hour: $hour, minute: $minute);

        [$hourEnd, $minuteEnd] = TimeZonesConversions::getHourMinuteFromTimeString($schedule->end_time);

        $dayEnd = $date->setTime(hour: $hourEnd, minute: $minuteEnd);

        while ($slot->addMinutes($service->duration)->lessThanOrEqualTo($dayEnd)) {
            $slotEnd = $slot->addMinutes($service->duration);

            // Ensure this slot does not overlap with an existing appointment
            $conflict = $appointments->first(function (Appointment $appointment) use ($slot, $slotEnd) {
                return
                    $appointment->start_time->lessThan($slotEnd)
                    && $appointment->end_time->greaterThan($slot);
            });

            if ($conflict === null && $this->checkNotInCoffeeBreakBounds($schedule, $slot, $slotEnd)) {
                $availableSlots[] = $slot->setTimezone(request()->header('Timezone'))->toISOString(true);
            }

            // Move to the next possible slot
            $slot = $slot->addMinutes($quant);
        }

        return $availableSlots;
    }

    /**
     * @throws Exception
     */
    public function getCalendarEnd(User $vendor): ?CarbonInterface
    {
        /** @var null|Schedule $schedule */
        $schedule = $vendor
            ->schedules()
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        if ($schedule === null) {
            return null;
        }

        [$hour, $minute] = TimeZonesConversions::getHourMinuteFromTimeString($schedule->end_time);

        return CarbonImmutable::parse($schedule->end_date)
            ->setTime(hour: $hour, minute: $minute)
            ->setTimezone(request()->header('Timezone'));
    }

    /**
     * @throws Exception
     */
    protected function checkNotInCoffeeBreakBounds(Schedule $schedule, CarbonImmutable $start, CarbonImmutable $end): bool
    {
        [$hour, $minute] = TimeZonesConversions::getHourMinuteFromTimeString($schedule->break_start);
        $breakStart = $start->setTime(hour: $hour, minute: $minute);
        [$hour, $minute] = TimeZonesConversions::getHourMinuteFromTimeString($schedule->break_end);
        $breakEnd = $end->setTime(hour: $hour, minute: $minute);

        return
            ($start->greaterThanOrEqualTo($breakEnd) && $end->greaterThan($breakEnd))
            || ($start->lessThan($breakStart) && $end->lessThan($breakStart));
    }
}
// request()->headers->set('Timezone', 'Asia/Yekaterinburg'); (new AvailabilityService)->getAvailableSlots(Service::find(2), Carbon\Carbon::parse('2025-04-01'))
