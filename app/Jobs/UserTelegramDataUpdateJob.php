<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Services\Telegram\DTO\TelegramUserData;

class UserTelegramDataUpdateJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $userId,
        public readonly TelegramUserData $tgUser,
        public readonly string $tz,
        public readonly string $hash,
    ) {}

    public function handle(): void
    {
        $user = User::query()->find($this->userId);

        $user->forceFill([
            'tg_first_name' => $this->tgUser->first_name,
            'tg_added_to_attachment_menu' => $this->tgUser->added_to_attachment_menu,
            'tg_allows_write_to_pm' => $this->tgUser->allows_write_to_pm,
            'tg_is_bot' => $this->tgUser->is_bot,
            'tg_is_premium' => $this->tgUser->is_premium,
            'tg_language_code' => $this->tgUser->language_code,
            'tg_last_name' => $this->tgUser->last_name,
            'tg_photo_url' => $this->tgUser->photo_url,
            'tg_username' => $this->tgUser->username,
            'timezone' => $this->tz,
            'hash' => $this->hash,
        ]);

        $user->save();
    }
}
