<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Holiday look of the public website, switched on and off by date (Philippine time):
 * 1–25 December = Christmas, 26 December – 6 January = New Year, otherwise none.
 */
class Holiday
{
    public static function season(): ?string
    {
        $now = Carbon::now('Asia/Manila');
        $m = (int) $now->month;
        $d = (int) $now->day;

        return match (true) {
            $m === 12 && $d <= 25 => 'christmas',
            ($m === 12 && $d >= 26) || ($m === 1 && $d <= 6) => 'newyear',
            default => null,
        };
    }
}
