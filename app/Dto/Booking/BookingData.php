<?php

namespace App\Dto\Booking;

use App\Models\Service;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Data;
use Brick\PhoneNumber\PhoneNumber;

class BookingData extends Data
{
    public function __construct(
        public readonly Service $service,
        public readonly CarbonInterface $slot,
        public readonly ?string $comment = null,
        public readonly ?PhoneNumber $phone = null,
    ) {
        $this->service->loadMissing([
            'user',
        ]);
    }
}
