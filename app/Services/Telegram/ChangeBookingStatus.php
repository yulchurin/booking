<?php

namespace App\Services\Telegram;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Services\Booking\BookingService;

class ChangeBookingStatus
{
    protected ?Appointment $appointment;

    protected ?User $vendor;

    protected ?User $client;

    public function __construct(
        public readonly string $command,
        public readonly int $tgUserId,
    ) {}

    public function handle(): void
    {
        $command = Str::beforeLast($this->command, '/');
        $command = Str::afterLast($command, '/');

        if (method_exists($this, $command) === false) {
            Log::warning("WTF?! NO METHOD!!! cmd: {$this->command} tg_id: {$this->tgUserId}");

            return;
        }

        if ($this->setup($command) === false) {
            Log::warning("WTF?! CANT SETUP! cmd: {$this->command} tg_id: {$this->tgUserId}");

            return;
        }

        $this->{$command}();
    }

    protected function decline(): void
    {
        BookingService::decline($this->appointment, 'Declined By Bot', true);
    }

    protected function confirm(): void
    {
        BookingService::confirm($this->appointment, 'Confirmed By Bot', true);
    }

    protected function cancel(): void
    {
        BookingService::cancel($this->appointment, 'Cancelled From Chat', true);
    }

    protected function setup(string $command): bool
    {
        $aid = (int) Str::afterLast($this->command, '/');
        $this->appointment = Appointment::query()->find($aid);

        if ($this->appointment === null) {
            Log::warning("WTF?! cmd: {$this->command} tg_id: {$this->tgUserId}");

            return false;
        }

        if (in_array($command, ['confirm', 'decline'])) {
            return $this->setForVendor();
        }

        if (in_array($command, ['cancel'])) {
            return $this->setForClient();
        }

        return false;
    }

    protected function setForClient(): bool
    {
        $this->client = User::query()->where('telegram_id', $this->tgUserId)->first();

        if (BookingService::ensureThatClientIsCorrect($this->client, $this->appointment) === false) {
            Log::warning("WTF?! CLIENT MISMATCH!!! cmd: {$this->command} tg_id: {$this->tgUserId}");

            return false;
        }

        $this->vendor = $this->appointment->vendor;

        return true;
    }

    protected function setForVendor(): bool
    {
        $this->vendor = User::query()->where('telegram_id', $this->tgUserId)->first();

        if ($this->vendor === null) {
            Log::warning("WTF?! Vendor Not Found! cmd: {$this->command} tg_id: {$this->tgUserId}");

            return false;
        }

        if (BookingService::ensureThatVendorIsCorrect($this->vendor, $this->appointment) === false) {
            Log::warning("WTF?! VENDOR MISMATCH!!! cmd: {$this->command} tg_id: {$this->tgUserId}");

            return false;
        }

        $this->client = $this->appointment->client;

        return true;
    }
}
