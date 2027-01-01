<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use DateTimeInterface;
use JmapClient\Enums\Calendar\EventFrequency;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class EventRecurrenceRuleParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'RecurrenceRule');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function frequency(EventFrequency $value): static
    {
        $this->parameter('frequency', $value->value);
        return $this;
    }

    public function interval(int|null $value = null): static
    {
        $this->parameter('interval', $value);
        return $this;
    }

    public function count(int|null $value = null): static
    {
        $this->parameter('count', $value);
        return $this;
    }

    public function until(DateTimeInterface|null $value = null): static
    {
        $this->parameter('until', $value === null ? null : RequestDate::local($value));
        return $this;
    }

    public function scale(string|null $value = null): static
    {
        $this->parameter('rscale', $value);
        return $this;
    }

    /**
     * Append or select a weekday, or clear the list
     *
     * @param int|bool|null $id True to append, an existing index to select, or null to clear
     * @return ($id is null ? static : EventRecurrenceDayParameters)
     */
    public function byDayOfWeek(int|bool|null $id = null): EventRecurrenceDayParameters|static
    {
        if ($id === null) {
            return $this->parameter('byDay', null);
        }

        $id = $this->parameterIndex('byDay', $id);
        return new EventRecurrenceDayParameters($this->_parameters->byDay[$id]);
    }

    public function byDayOfMonth(int ...$value): static
    {
        return $this->parameter('byMonthDay', $value === [] ? null : $value);
    }

    public function byDayOfYear(int ...$value): static
    {
        return $this->parameter('byYearDay', $value === [] ? null : $value);
    }

    public function byWeekOfYear(int ...$value): static
    {
        return $this->parameter('byWeekNo', $value === [] ? null : $value);
    }

    /**
     * Months are strings in JSCalendar, "1" to "12" with an "L" suffix for leap months (RFC 8984 4.3.3)
     */
    public function byMonthOfYear(int|string ...$value): static
    {
        $months = [];
        foreach ($value as $month) {
            $months[] = (string)$month;
        }
        return $this->parameter('byMonth', $months === [] ? null : $months);
    }

    public function byHour(int ...$value): static
    {
        return $this->parameter('byHour', $value === [] ? null : $value);
    }

    public function byMinute(int ...$value): static
    {
        return $this->parameter('byMinute', $value === [] ? null : $value);
    }

    public function bySecond(int ...$value): static
    {
        return $this->parameter('bySecond', $value === [] ? null : $value);
    }

    public function byPosition(int ...$value): static
    {
        return $this->parameter('bySetPosition', $value === [] ? null : $value);
    }
}
