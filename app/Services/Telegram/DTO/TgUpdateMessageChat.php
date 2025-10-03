<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class TgUpdateMessageChat extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $type,
        public readonly ?string $first_name = null,
        public readonly ?string $last_name = null,
        public readonly ?string $username = null,
    ) {}
}
