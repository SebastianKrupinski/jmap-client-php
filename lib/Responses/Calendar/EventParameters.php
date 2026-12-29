<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Calendar;

use DateTimeImmutable;
use JmapClient\Enums\Calendar\EventMethod;
use JmapClient\Responses\ResponseDate;

class EventParameters extends EventCommonParameters
{
    /* Metadata Properties */

    public function in(): array|null
    {
        return $this->parameterKeys('calendarIds');
    }

    public function id(): string|null
    {
        return $this->parameter('id');
    }

    public function uid(): string|null
    {
        return $this->parameter('uid');
    }

    public function method(): EventMethod|null
    {
        $value = $this->parameter('method');
        return is_string($value) ? EventMethod::tryFrom($value) : null;
    }

    public function created(): DateTimeImmutable|null
    {
        return ResponseDate::utc($this->parameter('created'));
    }

    public function updated(): DateTimeImmutable|null
    {
        return ResponseDate::utc($this->parameter('updated'));
    }

    /**
     * Id of the stored event an expanded occurrence comes from, null for stored events
     */
    public function baseEventId(): string|null
    {
        return $this->parameter('baseEventId');
    }

    /* Scheduling Properties */

    public function organizer(): string|null
    {
        return $this->parameter('organizerCalendarAddress');
    }

    public function recurrenceRule(): EventRecurrenceRuleParameters|null
    {
        if ($this->parameter('recurrenceRule')) {
            return new EventRecurrenceRuleParameters($this->parameter('recurrenceRule'));
        }
        return null;
    }

    /**
     * Recurrence id of a single occurrence, in its own time zone or else that of the event
     */
    public function recurrenceId(): DateTimeImmutable|null
    {
        return ResponseDate::local($this->parameter('recurrenceId'), $this->parameter('recurrenceIdTimeZone') ?? $this->parameter('timeZone'));
    }

    public function recurrenceExclusions(): array
    {
        return $this->parameter('excludedRecurrenceRules') ?? [];
    }

    /**
     * @return array<string,EventMutationParameters>
     */
    public function recurrenceMutations(): array
    {
        $collection = $this->parameter('recurrenceOverrides') ?? [];
        foreach ($collection as $key => $data) {
            $collection[$key] = new EventMutationParameters($data);
        }
        return $collection;
    }
}
