<?php

namespace App\Enums;

/**
 * Days of the week for doctor schedule management.
 */
enum DayOfWeek: string
{
    case Monday    = 'monday';
    case Tuesday   = 'tuesday';
    case Wednesday = 'wednesday';
    case Thursday  = 'thursday';
    case Friday    = 'friday';
    case Saturday  = 'saturday';
    case Sunday    = 'sunday';

    public function label(): string
    {
        return match ($this) {
            self::Monday    => 'Monday',
            self::Tuesday   => 'Tuesday',
            self::Wednesday => 'Wednesday',
            self::Thursday  => 'Thursday',
            self::Friday    => 'Friday',
            self::Saturday  => 'Saturday',
            self::Sunday    => 'Sunday',
        };
    }

    /**
     * Get the short label (3-letter abbreviation).
     */
    public function shortLabel(): string
    {
        return match ($this) {
            self::Monday    => 'Mon',
            self::Tuesday   => 'Tue',
            self::Wednesday => 'Wed',
            self::Thursday  => 'Thu',
            self::Friday    => 'Fri',
            self::Saturday  => 'Sat',
            self::Sunday    => 'Sun',
        };
    }
}
