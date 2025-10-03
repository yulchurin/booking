<?php

namespace App\Services\Telegram;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\Telegram\DTO\TgUpdate;

final class TelegramWebhooks
{
    protected TgUpdate $update;

    public function __construct(Request $request)
    {
        $this->update = TgUpdate::from($request->all());
    }

    public function handle(): void
    {
        if ($this->update->callback_query?->data !== null && Str::startsWith($this->update->callback_query->data, 'booking')) {
            $s = new ChangeBookingStatus(
                command: $this->update->callback_query->data,
                tgUserId: $this->update->callback_query->message->chat->id,
            );

            $s->handle();
        }
    }

    protected function matchUserByTelegramId(): void
    {
        $text = $this->update->message?->text;

        $parameter = $this->retrieveCommandParameter($text);

        if ($parameter === false) {
            return;
        }

        /** @var User|null $user */
        $user = User::query()
            ->where('telegram_id', $parameter)
            ->first();

        if ($user === null) {
            return;
        }

        // something
    }

    private function retrieveCommandParameter(string $command): bool|string
    {
        if (Str::contains($command, 'start') === false) {
            return false;
        }

        $parameter = Str::afterLast($command, 'start ');

        if (empty($parameter) === true) {
            return false;
        }

        return $parameter;
    }
}
