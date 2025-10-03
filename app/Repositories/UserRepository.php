<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Exceptions\NotFoundException;
use Illuminate\Support\Facades\Cache;
use App\Jobs\UserTelegramDataUpdateJob;
use App\Services\Telegram\DTO\TelegramUserData;

use function trim;
use function sleep;
use function request;
use function mb_strtolower;

class UserRepository
{
    public function getTgUser(TelegramUserData $tgUser): User
    {
        $user = $this->makeUserByTgData($tgUser);

        if ($user === null) {
            Log::error('User not found');
            Log::error($tgUser->toArray());
            throw new NotFoundException;
        }

        if ($user->hash !== $this->makeHash($tgUser)) {
            $this->updateUserTgData($tgUser, $user);
        }

        return $user;
    }

    public function getByEmail(string $email): ?User
    {
        $email = trim(mb_strtolower($email)); // Postgres is case-sensitive!!!

        return User::query()->where('email', $email)->first();
    }

    public function makeUserByEmail(string $email, string $password): User
    {
        $email = trim(mb_strtolower($email)); // Postgres is case-sensitive!!!

        return $this->makeUser([
            'email' => $email,
            'name' => Str::beforeLast($email, '@'),
            'password' => Hash::make($password),
        ]);
    }

    protected function makeUser(array $fields): User
    {
        $h1 = hash('xxh3', Str::random(300) . Str::uuid()->toString());
        $h2 = hash('adler32', Str::random(30) . Str::uuid()->toString());
        $secret = "{$h1}{$h2}";
        $tz = request()->header('Timezone');

        $data = [
            'timezone' => $tz,
            'secret' => $secret,
        ];

        $user = new User;
        $user->forceFill([
            ...$data,
            ...$fields,
        ]);
        $user->save();

        return $user;
    }

    protected function makeUserByTgData(TelegramUserData $tgUser): ?User
    {
        $user = User::query()->where('telegram_id', $tgUser->id)->first();

        if ($user !== null) {
            return $user;
        }

        $lock = Cache::lock("creating-for-tg-{$tgUser->id}", 2);

        if ($lock->get()) {
            $user = User::query()
                ->where('telegram_id', $tgUser->id)
                ->firstOr(function () use ($tgUser) {
                    return $this->makeUser([
                        'telegram_id' => $tgUser->id,
                        'name' => $tgUser->first_name,
                        'tg_first_name' => $tgUser->first_name,
                        'tg_added_to_attachment_menu' => $tgUser->added_to_attachment_menu,
                        'tg_allows_write_to_pm' => $tgUser->allows_write_to_pm,
                        'tg_is_bot' => $tgUser->is_bot,
                        'tg_is_premium' => $tgUser->is_premium,
                        'tg_language_code' => $tgUser->language_code,
                        'tg_last_name' => $tgUser->last_name,
                        'tg_photo_url' => $tgUser->photo_url,
                        'tg_username' => $tgUser->username,
                    ]);
                });

            if (empty($user->hash) === true) {
                $user->hash = $this->makeHash($tgUser);
                $user->save();
            }

            return $user;
        } else {
            sleep(2);

            return User::query()->where('telegram_id', $tgUser->id)->first();
        }
    }

    protected function makeHash(TelegramUserData $tgUser): string
    {
        $tz = request()->header('Timezone');

        return hash('xxh3', json_encode([
            $tgUser->id,
            $tgUser->first_name,
            $tgUser->is_premium,
            $tgUser->language_code,
            $tgUser->last_name,
            $tgUser->username,
            $tgUser->photo_url,
            $tz,
        ]));
    }

    protected function updateUserTgData(TelegramUserData $tgUser, User $user): void
    {
        UserTelegramDataUpdateJob::dispatch(
            $user->id,
            $tgUser,
            request()->header('Timezone'),
            $this->makeHash($tgUser),
        );
    }
}
