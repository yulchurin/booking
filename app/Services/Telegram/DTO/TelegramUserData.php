<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

/**
 * @see https://core.telegram.org/bots/webapps#webappuser
 */
class TelegramUserData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $first_name,
        public readonly ?string $last_name = null,
        public readonly ?string $username = null,
        public readonly ?bool $added_to_attachment_menu = null,
        public readonly ?bool $allows_write_to_pm = null,
        public readonly ?bool $is_bot = null,
        public readonly ?bool $is_premium = null,
        public readonly ?string $language_code = null,
        public readonly ?string $photo_url = null,
        public readonly ?int $auth_date = null,
        public readonly ?string $hash = null,
    ) {}
}
