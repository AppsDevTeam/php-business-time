<?php

namespace BusinessTime;

use Carbon\Carbon;
use Carbon\CarbonInterval;
use DateInterval;
use Time\Duration;

/**
 * Add real unit access methods to the date interval class.
 *
 * Ensure correct type-hinting on these methods.
 *
 * @method static seconds(int $seconds = 1)
 * @method static minutes(int $minutes = 1)
 * @method static hour(int $hours = 1)
 * @method static hours(int $hours = 1)
 * @method static days(int $days = 1)
 */
class Interval extends CarbonInterval
{
    /**
     * @return float
     */
    public function inDays(): float
    {
        return $this->inHours() / 24;
    }

    /**
     * @return float
     */
    public function inHours(): float
    {
        return $this->inMinutes() / 60;
    }

    /**
     * @return float
     */
    public function inMinutes(): float
    {
        return $this->inSeconds() / 60;
    }

    /**
     * @return int
     */
    public function inSeconds(): int
    {
        return round((new Carbon())->add($this)->diffInUTCSeconds(new Carbon(), true));
    }

    /**
     * @param DateInterval $interval
     *
     * @return float
     */
    public function asMultipleOf(DateInterval $interval): float
    {
        $interval = self::instance($interval);

        return $this->inSeconds() / $interval->inSeconds();
    }

    /**
     * Normalise human description to use sensible units. The default for
     * intervals is to use whichever arbitrary units they are specified in,
     * leading to e.g. "480 minutes" instead of "8 hours".
     *
     * @param bool $syntax
     * @param bool $short
     * @param int  $parts
     * @param null $options
     *
     * @throws \Exception
     *
     * @return string
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function forHumans(
        $syntax = true,
        $short = false,
        $parts = 2,
        $options = null
    ): string {
        return (new Carbon())->add($this)->diffForHumans(null, $syntax, $short, $parts);
    }

    /**
     * Normalise instance creation to seconds.
     *
     * Carbon >= 3.15 widened the parent signature to DateInterval|Duration;
     * the union type keeps the override compatible with older Carbon too.
     *
     * @param DateInterval|Duration $interval
     * @param array                 $skip
     * @param bool                  $skipCopy
     *
     * @return static
     */
    public static function instance(
        DateInterval|Duration $interval,
        array $skip = [],
        bool $skipCopy = false
    ): static {
        if (!$interval instanceof DateInterval) {
            $interval = CarbonInterval::instance($interval);
        }

        return self::seconds(
            self::intervalToSeconds($interval, true)
        );
    }

    /**
     * @param DateInterval $dateInterval
     * @param bool         $trimMicroseconds
     *
     * @return int
     */
    public static function intervalToSeconds(
        DateInterval $dateInterval,
        $trimMicroseconds = true
    ): int {
        $dateInterval->f =
            $trimMicroseconds ||
            version_compare(PHP_VERSION, '7.1.0-dev', '<') ? 0 :
                $dateInterval->f;

        return round((new Carbon())->add($dateInterval)->diffInUTCSeconds(
            new Carbon(),
			true
        ));
    }
}
