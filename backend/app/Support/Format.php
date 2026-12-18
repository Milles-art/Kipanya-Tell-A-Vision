<?php

namespace App\Support;

class Format
{
    public static function views(int $count): string
    {
        if ($count >= 1_000_000) {
            return rtrim(rtrim(number_format($count / 1_000_000, 1), '0'), '.').'M';
        }

        if ($count >= 1_000) {
            return rtrim(rtrim(number_format($count / 1_000, 1), '0'), '.').'K';
        }

        return (string) $count;
    }
}
