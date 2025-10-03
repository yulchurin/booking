<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;

class TgUpdateMessage extends Data
{
    public function __construct(
        public readonly int $message_id,
        public readonly int $date,
        public readonly ?string $text,

        public readonly ?TgUpdateMessageFrom $from = null,
        public readonly ?TgUpdateMessageChat $chat = null,

        #[DataCollectionOf(TgUpdateMessageEntities::class)]
        public readonly ?array $entities = null,
    ) {}
}
