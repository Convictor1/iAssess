<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Scheduling/Calendar configuration
 * - Controls working hours, blackout dates (weekends, holidays, municipal events)
 */
class Schedule extends BaseConfig
{
    /**
     * PHP timezone identifier used for scheduling logic
     */
    public string $timezone = 'Asia/Manila';

    /**
     * Same-day scheduling buffer (in hours). Any slot earlier than now + buffer is unavailable.
     */
    public int $sameDayBufferHours = 4;

    /**
     * Working hours (24h HH:MM) when appointments can be scheduled.
     */
    public array $workingHours = [
        '08:00',
        '09:00',
        '10:00',
        '11:00',
        '13:00',
        '14:00',
        '15:00',
        '16:00',
    ];

    /**
     * Disable these weekdays entirely.
     * Uses ISO-8601 numeric representation of the day of the week: 1 (Mon) .. 7 (Sun)
     * Default: 6 (Saturday), 7 (Sunday)
     */
    public array $disabledWeekdays = [6, 7];

    /**
     * Recurring blackout dates every year (MM-DD), e.g., nationwide fixed holidays and local fiestas.
     * Note: Movable feasts (Holy Week, Eid) are NOT included here and should be added in one-off list when proclaimed.
     */
    public array $recurringBlackoutMd = [
        // Nationwide regular/special (fixed-date) holidays
        '01-01', // New Year's Day
        '04-09', // Araw ng Kagitingan (fixed date)
        '05-01', // Labor Day
        '06-12', // Independence Day
        '11-01', // All Saints' Day
        '11-02', // All Souls' Day (often special)
        '12-08', // Immaculate Conception (special)
        '12-24', // Christmas Eve (special working, commonly observed)
        '12-25', // Christmas Day
        '12-30', // Rizal Day
        '12-31', // New Year's Eve (special working)

        // Iriga City - Tinagba Festival (commonly observed on February 11)
        // Adjust if the LGU proclaims a different date in a given year
        '02-11',
    ];

    /**
     * One-off blackout dates in absolute format (YYYY-MM-DD), e.g., proclamations for Holy Week/Eid or LGU advisories.
     */
    public array $oneOffBlackoutYmd = [
        // Example: '2025-04-17', '2025-04-18' // Maundy Thursday, Good Friday (set when officially proclaimed)
    ];
}
