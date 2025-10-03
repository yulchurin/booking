<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class TgUpdateMessageFrom extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly bool $is_bot,
        public readonly string $first_name,
        public readonly ?string $last_name = null,
        public readonly ?string $username = null,
        public readonly ?string $language_code = null,
    ) {}
}
