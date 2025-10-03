<?php

namespace App\Notifications\Vendor;

use Illuminate\Support\Facades\Log;
use App\Exceptions\UnauthorizedException;

trait CheckRelationTrait
{
    protected function ensureNotifyCorrectVendor(object $notifiable): void
    {
        // Avoid send notification on service and vendor mismatch...
        if (
            $this->appointment->service->user_id !== $notifiable->id
            || $this->appointment->vendor_id !== $notifiable->id
        ) {
            Log::warning('user ids MISMATCH on notification');

            throw new UnauthorizedException('Mismatch users...');
        }
    }

    protected function ensureNotifyCorrectUser(object $notifiable): void
    {
        if ($this->appointment->client_id !== $notifiable->id && $this->appointment->vendor_id !== $notifiable->id) {
            Log::warning('WTF WTF WTF user ids MISMATCH on notification');

            throw new UnauthorizedException('Mismatch users...');
        }
    }
}
