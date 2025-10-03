<?php

namespace App\Services\Booking;

use App\Enums\Status;
use App\Models\Appointment;
use App\Models\ScheduleException;
use App\Jobs\StatusChangedByVendorJob;

final readonly class DeclineAffectedByException
{
    public function __construct(
        public ScheduleException $exception,
    ) {}

    public function __invoke(): void
    {
        $affected = Appointment::query()
            ->where('vendor_id', $this->exception->user_id)
            ->where('status', '!=', Status::DECLINED)
            ->where('start_time', '>', now())
            ->whereDate('start_time', '>=', $this->exception->start_date)
            ->whereDate('end_time', '<=', $this->exception->end_date)
            ->whereTime('start_time', '<', $this->exception->end_time)
            ->whereTime('end_time', '>', $this->exception->start_time);

        $affected->chunkById(100, function ($chunkedAppointments) {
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
