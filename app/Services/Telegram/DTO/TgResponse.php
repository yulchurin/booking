<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class TgResponse extends Data
{
    /** @var array<TgUpdate> */
    public readonly array $result;

    public function __construct(
        public readonly bool $ok,
        array $result,
    ) {
        $construction = [];

        foreach ($result as $item) {
            $construction[] = TgUpdate::from($item);
        }

        $this->result = $construction;
    }
}
