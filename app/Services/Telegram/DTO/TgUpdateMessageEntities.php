<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class TgUpdateMessageEntities extends Data
{
    public function __construct(
        public readonly ?int $offset = null,
        public readonly ?int $length = null,
        public readonly ?string $type = null,
    ) {}
}
