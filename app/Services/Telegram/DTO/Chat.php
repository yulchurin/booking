<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class Chat extends Data
{
    public function __construct(
        public readonly string|int|null $id,
        public readonly ?string $title,
        public readonly ?string $type,
    ) {}
}
