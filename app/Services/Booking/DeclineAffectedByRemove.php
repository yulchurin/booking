<?php

namespace App\Services\Booking;

use App\Enums\Status;
use App\Models\Schedule;
use App\Models\Appointment;
use App\Jobs\StatusChangedByVendorJob;

final readonly class DeclineAffectedByRemove
{
    public function __construct(
        public Schedule $schedule,
    ) {}

    public function __invoke(): void
    {
        $affectedAppointments = Appointment::query()
            ->where('vendor_id', $this->schedule->user_id)
            ->where('status', '!=', Status::DECLINED)
            ->where('start_time', '>', now())
            ->where(function ($query) {
                $query
                    ->whereDate('start_time', '>=', $this->schedule->start_date)
                    ->whereDate('end_time', '<=', $this->schedule->end_date);
            });

        $affectedAppointments->chunkById(100, function ($chunkedAppointments) {
            /** @var Appointment $appointment */
            foreach ($chunkedAppointments as $appointment) {
                StatusChangedByVendorJob::dispatch(
                    $appointment->id,
                    Status::DECLINED->value,
                    'Расписание работы было изменено'
                );
            }
        });
    }
}
