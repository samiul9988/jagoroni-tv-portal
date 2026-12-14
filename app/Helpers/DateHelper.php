<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    private const BN_DIGITS = ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'];

    /**
     * A Bangla "x আগে" relative-time string that doesn't depend on the
     * app's current locale (which isn't reliably 'bn' on every frontend
     * route) the way Carbon's own diffForHumans()->locale('bn') does.
     *
     * @param  \Illuminate\Support\Carbon|\Carbon\Carbon|string  $date
     */
    public static function bnAgo($date): string
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);
        $diffInSeconds = max(0, $date->diffInSeconds(now()));

        $units = [
            ['বছর', 31536000],
            ['মাস', 2592000],
            ['সপ্তাহ', 604800],
            ['দিন', 86400],
            ['ঘণ্টা', 3600],
            ['মিনিট', 60],
        ];

        foreach ($units as [$label, $seconds]) {
            $value = intdiv($diffInSeconds, $seconds);
            if ($value >= 1) {
                return self::toBnDigits($value) . ' ' . $label . ' আগে';
            }
        }

        return 'কিছুক্ষণ আগে';
    }

    public static function toBnDigits($value): string
    {
        return strtr((string) $value, self::BN_DIGITS);
    }
}
