<?php

namespace App\Services\Telegram;

use Illuminate\Support\Str;
use App\Services\Telegram\DTO\TelegramUserData;

use function strlen;

class TelegramDataValidate
{
    public static function getUser(string $initData): TelegramUserData
    {
        $initDataArray = explode('&', rawurldecode($initData));

        $userString = reset($initDataArray);

        $user = json_decode(Str::afterLast($userString, 'user='));

        return TelegramUserData::from($user);
    }

    /**
     * validate initData to ensure that it is from Telegram.
     *
     * @param string $initData init data from Telegram (`Telegram.WebApp.initData`)
     *
     * @return bool return true if its from Telegram otherwise false
     */
    public static function isSafe(string $initData): bool
    {
        [$checksum, $sortedInitData] = self::convertInitData($initData);

        return self::check($checksum, $sortedInitData);
    }

    public static function isSafeArray(array $initData): bool
    {
        [$checksum, $sortedInitData] = self::getCheckingArrayForArray($initData);

        return self::checkOfArray($checksum, $sortedInitData);
    }

    protected static function checkOfArray(string $checksum, string $sortedInitData): bool
    {
        $secretKey = hash('sha256', config('telegram.bot'), true);
        $hash = bin2hex(hash_hmac('sha256', $sortedInitData, $secretKey, true));

        return 0 === strcmp($hash, $checksum);
    }

    protected static function check(string $checksum, string $sortedInitData): bool
    {
        $secretKey = hash_hmac('sha256', config('telegram.bot'), 'WebAppData', true);
        $hash = bin2hex(hash_hmac('sha256', $sortedInitData, $secretKey, true));

        return 0 === strcmp($hash, $checksum);
    }

    protected static function getCheckingArray(array $initDataArray): array
    {
        $needle = 'hash=';
        $hash = '';

        foreach ($initDataArray as $key => &$data) {
            if (str_starts_with($data, $needle)) {
                $hash = substr_replace($data, '', 0, strlen($needle));
                $data = null;
            }
        }

        $initDataArray = array_filter($initDataArray);
        sort($initDataArray);

        return [
            $hash,
            implode("\n", $initDataArray),
        ];
    }

    protected static function getCheckingArrayForArray(array $initDataArray): array
    {
        $hash = '';

        foreach ($initDataArray as $key => &$data) {
            if ($key === 'hash') {
                $hash = $data;
                $data = null;

                continue;
            }

            $data = "{$key}={$data}";
        }

        $initDataArray = array_filter($initDataArray);
        ksort($initDataArray);

        return [
            $hash,
            implode("\n", $initDataArray),
        ];
    }

    /**
     * convert init data to `key=value` and sort it `alphabetically`.
     *
     * @param string $initData init data from Telegram (`Telegram.WebApp.initData`)
     *
     * return array{0: string, 1: string, 2: array<string>}
     */
    protected static function convertInitData(string $initData): array
    {
        $initDataArray = explode('&', rawurldecode($initData));

        return self::getCheckingArray($initDataArray);
    }
}
