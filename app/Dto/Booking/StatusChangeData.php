<?php

namespace App\Dto\Booking;

use App\Enums\Status;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Attributes\WithCast;

class StatusChangeData extends Data
{
    public function __construct(
        #[WithCast(EnumCast::class)]
        public readonly Status $status,
        public readonly ?string $comment = null,
    ) {}
}
