<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class MyChatMember extends Data
{
    public function __construct(
        public readonly ?Chat $chat = null,
        public readonly ?TgUpdateMessageFrom $from = null,
        public readonly ?int $date = null,
        public readonly ?ChatMember $old_chat_member = null,
        public readonly ?ChatMember $new_chat_member = null,
    ) {}
}
