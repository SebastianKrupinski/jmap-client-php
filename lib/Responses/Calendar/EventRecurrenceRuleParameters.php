<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Calendar;

use DateTimeImmutable;
use JmapClient\Enums\Calendar\EventFrequency;
use JmapClient\Responses\ResponseDate;
use JmapClient\Responses\ResponseParameters;

class EventRecurrenceRuleParameters extends ResponseParameters
{
    public function frequency(): EventFrequency|null
    {
        $value = $this->parameter('frequency');
        return is_string($value) ? EventFrequency::tryFrom($value) : null;
    }

    public function interval(): int
    {
        return $this->parameter('interval') ?? 1;
    }

    public function count(): int|null
    {
        return $this->parameter('count');
    }

    /**
     * @param string|null $timeZone time zone to read the date in, that of the event or task
     */
    public function until(?string $timeZone = null): DateTimeImmutable|null
    {
        return ResponseDate::local($this->parameter('until'), $timeZone);
    }

    public function scale(): string
    {
        return $this->parameter('rscale') ?? 'gregorian';
    }

    public function byDayOfWeek(): array
    {
        return $this->parameter('byDay') ?? [];
    }

    public function byDayOfMonth(): array
    {
        return $this->parameter('byMonthDay') ?? [];
    }

    public function byDayOfYear(): array
    {
        return $this->parameter('byYearDay') ?? [];
    }

    public function byWeekOfYear(): array
    {
        return $this->parameter('byWeekNo') ?? [];
    }

    public function byMonthOfYear(): array
    {
        return $this->parameter('byMonth') ?? [];
    }

    public function byHour(): array
    {
        return $this->parameter('byHour') ?? [];
    }

    public function byMinute(): array
    {
        return $this->parameter('byMinute') ?? [];
    }

    public function bySecond(): array
    {
        return $this->parameter('bySecond') ?? [];
    }

    public function byPosition(): array
    {
        return $this->parameter('bySetPosition') ?? [];
    }
}
