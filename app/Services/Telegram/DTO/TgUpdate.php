<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class TgUpdate extends Data
{
    public function __construct(
        public readonly null|int|string $update_id = null,
        public readonly ?TgUpdateMessage $message = null,
        public readonly ?MyChatMember $my_chat_member = null,
        public readonly ?TgCallBackQuery $callback_query = null,
    ) {}
}
