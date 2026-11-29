<?php

namespace App\Actions;

use Carbon\CarbonImmutable;

class AttendanceSchedule
{
    public const TIMEZONE = 'Asia/Ho_Chi_Minh';

    public const LABELS = [
        'on_time' => 'Đúng giờ',
        'late' => 'Đi muộn',
        'absent' => 'Vắng',
        'pending' => 'Chưa điểm danh',
        'future' => 'Chưa đến ngày',
        'off' => 'Ngày nghỉ',
        'inactive' => '—',
    ];

    public static function now()
    {
        return CarbonImmutable::instance(now(self::TIMEZONE))->micro(0);
    }

    public static function closingTime(CarbonImmutable $day)
    {
        return $day->setTime(10, 0);
    }

    public static function window(CarbonImmutable $time)
    {
        if ($time->isSunday()) {
            return 'off';
        }
        if ($time->lt($time->setTime(6, 0))) {
            return 'early';
        }
        if ($time->gt(self::closingTime($time))) {
            return 'absent';
        }

        return self::arrivalStatus($time);
    }

    public static function arrivalStatus($time)
    {
        return $time->format('H:i:s') <= '08:10:00' ? 'on_time' : 'late';
    }

    public static function reportDay(CarbonImmutable $day, CarbonImmutable $now, $periods, $attendance)
    {
        if ($attendance) {
            $time = $attendance->checked_in_at->copy()->timezone(self::TIMEZONE);
            return ['status' => self::arrivalStatus($time), 'time' => $time->format('H:i:s')];
        }

        $close = self::closingTime($day);
        $required = $periods->contains(function ($period) use ($close) {
            return $period->started_at->lte($close) && (!$period->ended_at || $period->ended_at->gt($close));
        });

        $status = 'inactive';
        if ($required) {
            $status = $day->isSunday() ? 'off' : ($day->gt($now) ? 'future' : ($now->gt($close) ? 'absent' : 'pending'));
        }

        return ['status' => $status, 'time' => null];
    }
}
