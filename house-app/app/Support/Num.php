<?php

namespace App\Support;

class Num
{
    /**
     * Convert ASCII digits in a value to Bengali numerals.
     */
    public static function bn(int|string|null $value): string
    {
        return strtr((string) $value, [
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
        ]);
    }

    /**
     * A thousands-separated taka amount in Bengali numerals, e.g. ৳১২,০০০.
     */
    public static function taka(int|string|null $value): string
    {
        return '৳' . self::bn(number_format((int) $value));
    }
}
