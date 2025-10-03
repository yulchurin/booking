<?php

namespace App\Services\Booking;

use App\Enums\Status;
use App\Models\Schedule;
use App\Models\Appointment;
use App\Jobs\StatusChangedByVendorJob;

final readonly class DeclineAffected
{
    public function __construct(
        public Schedule $old,
        public Schedule $new
    ) {}

    public function __invoke(): void
    {
        $affectedAppointments = Appointment::query()
            ->where('vendor_id', $this->old->user_id)
            ->where('status', '!=', Status::DECLINED)
            ->where('start_time', '>', now())
            ->where(function ($query) {
                // Appointments outside the new schedule range
                $query
                    ->where('start_time', '<', $this->new->start_date . ' ' . $this->new->start_time)
                    ->orWhere('end_time', '>', $this->new->end_date . ' ' . $this->new->end_time);
            })
            ->orWhere(function ($query) {
                // Appointments that were valid in the old schedule but not in the new one
                $query
                    ->whereBetween('start_time', [
                        $this->old->start_date . ' ' . $this->old->start_time,
                        $this->old->end_date . ' ' . $this->old->end_time,
                    ])
                    ->whereNotBetween('start_time', [
                        $this->new->start_date . ' ' . $this->new->start_time,
                        $this->new->end_date . ' ' . $this->new->end_time,
                    ]);
            })
            ->orWhere(function ($query) {
                // Appointments that fall within the break period
                $query
                    ->whereRaw("TO_CHAR(start_time, 'HH24:MI') BETWEEN ? AND ?", [
                        $this->new->break_start, $this->new->break_end,
                    ])
                    ->orWhereRaw("TO_CHAR(end_time, 'HH24:MI') BETWEEN ? AND ?", [
                        $this->new->break_start, $this->new->break_end,
                    ]);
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
