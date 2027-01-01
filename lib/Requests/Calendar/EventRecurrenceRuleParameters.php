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

    public function interval(int|null $value): static
    {
        $this->parameter('interval', $value);
        return $this;
    }

    public function count(int|null $value): static
    {
        $this->parameter('count', $value);
        return $this;
    }

    public function until(DateTimeInterface|null $value): static
    {
        $this->parameter('until', $value === null ? null : RequestDate::local($value));
        return $this;
    }

    public function scale(string|null $value): static
    {
        $this->parameter('rscale', $value);
        return $this;
    }

    /**
     * Get or append a weekday, or clear the entire list
     *
     * @param int|null $id Entry index or null to append
     * @param bool $clear
     * @return ($clear is true ? static : EventRecurrenceDayParameters)
     */
    public function byDayOfWeek(?int $id = null, bool $clear = false): EventRecurrenceDayParameters|static
    {
        if ($clear) {
            return $this->parameter('byDay', null);
        }

        if (!isset($this->_parameters->byDay)) {
            $this->_parameters->byDay = [];
        }
        if ($id) {
            if (!isset($this->_parameters->byDay[$id])) {
                $this->_parameters->byDay[$id] = new \stdClass();
            }
            return new EventRecurrenceDayParameters($this->_parameters->byDay[$id]);
        } else {
            $this->_parameters->byDay[] = new \stdClass();
            return new EventRecurrenceDayParameters(
                $this->_parameters->byDay[array_key_last($this->_parameters->byDay)]
            );
        }
    }

    public function byDayOfMonth(int ...$value): static
    {
        $this->parameter('byMonthDay', $value);
        return $this;
    }

    public function byDayOfYear(int ...$value): static
    {
        $this->parameter('byYearDay', $value);
        return $this;
    }

    public function byWeekOfYear(int ...$value): static
    {
        $this->parameter('byWeekNo', $value);
        return $this;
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
        $this->parameter('byMonth', $months);
        return $this;
    }

    public function byHour(int ...$value): static
    {
        $this->parameter('byHour', $value);
        return $this;
    }

    public function byMinute(int ...$value): static
    {
        $this->parameter('byMinute', $value);
        return $this;
    }

    public function bySecond(int ...$value): static
    {
        $this->parameter('bySecond', $value);
        return $this;
    }

    public function byPosition(int ...$value): static
    {
        $this->parameter('bySetPosition', $value);
        return $this;
    }
}
