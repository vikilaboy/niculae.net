<?php

namespace App\Services;

use Carbon\Carbon;

class Period
{
    public static function getLastWorkingDay(Carbon $carbon): Carbon
    {
        $date = clone $carbon;

        if ($carbon->format('l') == 'Monday') {
            $date->subDays(3);
        } elseif ($carbon->format('l') == 'Sunday') {
            $date->subDays(2);
        } else {
            $date->subDay();
        }

        return $date;
    }

    public static function getWorkingDaysBetween(Carbon $start, Carbon $end, array $holidays = []): int
    {
        $currentYear = date('Y');

        $holidays = [
            Carbon::create($currentYear, 12, 25),
            Carbon::create($currentYear, 1, 1),
            Carbon::create($currentYear, 1, 2),
        ];

        return $start->diffInDaysFiltered(function (Carbon $date) use ($holidays) {
            return $date->isWeekday() && !in_array($date, $holidays);
        }, $end);
    }
}
