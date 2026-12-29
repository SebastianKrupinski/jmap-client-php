<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests;

use DateInterval;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;

/**
 * Formats date objects as the JMAP date and duration types
 */
final class RequestDate
{
    public const FORMAT_UTC = 'Y-m-d\TH:i:s\Z';
    public const FORMAT_LOCAL = 'Y-m-d\TH:i:s';
    public const FORMAT_OFFSET = 'Y-m-d\TH:i:sP';

    /**
     * UTCDate, the date is converted to UTC first (2026-11-12T11:00:00Z)
     */
    public static function utc(DateTimeInterface $value): string
    {
        return DateTimeImmutable::createFromInterface($value)->setTimezone(new DateTimeZone('UTC'))->format(self::FORMAT_UTC);
    }

    /**
     * LocalDateTime, the wall clock time of the date without a time zone (2026-11-12T12:00:00)
     */
    public static function local(DateTimeInterface $value): string
    {
        return $value->format(self::FORMAT_LOCAL);
    }

    /**
     * Date, the date with its UTC offset (2026-11-12T12:00:00+01:00)
     */
    public static function offset(DateTimeInterface $value): string
    {
        return $value->format(self::FORMAT_OFFSET);
    }

    /**
     * Format an interval as a JSCalendar Duration, which has no years or months
     */
    public static function duration(DateInterval $value): string
    {
        $days = $value->d;
        if ($value->y > 0 || $value->m > 0) {
            if ($value->days === false) {
                throw new InvalidArgumentException('A duration cannot hold years or months, give it in days');
            }
            $days = $value->days;
        }
        $time = ($value->h > 0 ? $value->h . 'H' : '') . ($value->i > 0 ? $value->i . 'M' : '') . ($value->s > 0 ? $value->s . 'S' : '');
        $duration = ($days > 0 ? $days . 'D' : '') . ($time !== '' ? 'T' . $time : '');

        return ($value->invert ? '-' : '') . 'P' . ($duration !== '' ? $duration : 'T0S');
    }
}
