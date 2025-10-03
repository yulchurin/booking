<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class TgCallBackQuery extends Data
{
    public function __construct(
        public readonly null|int|string $id,
        public readonly TgUpdateMessageFrom $from,
        public readonly TgUpdateMessage $message,
        public readonly null|int|string $chat_instance,
        public readonly ?string $data,
    ) {}
}
