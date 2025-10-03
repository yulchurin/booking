<?php

namespace App\Services\Tools;

use Illuminate\Support\Str;

class StringOperations
{
    public static function removeSpacesAndDashes(string $string): string
    {
        return Str::remove('-', Str::remove(' ', $string));
    }

    public static function removeBrackets(string $string): string
    {
        return Str::remove('(', Str::remove(')', $string));
    }

    public static function prepareForValidator(string $string): string
    {
        return self::removeBrackets(self::removeSpacesAndDashes($string));
    }

    public static function generateSmsCode(): string
    {
        $code = rand(100000, 999999);

        $parts = str_split($code, 3);

        return implode('-', $parts);
    }

    public static function compareSmsCode(string $received, string $sent): bool
    {
        return self::removeSpacesAndDashes($received) == self::removeSpacesAndDashes($sent);
    }
}
