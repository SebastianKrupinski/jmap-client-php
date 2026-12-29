<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Calendar;

use DateTimeImmutable;
use JmapClient\Enums\Calendar\EventAlertAction;
use JmapClient\Responses\ResponseDate;
use JmapClient\Responses\ResponseParameters;

class EventNotificationParameters extends ResponseParameters
{
    public function type(): string|null
    {
        return $this->parameter('@type');
    }

    public function action(): EventAlertAction|string|null
    {
        $value = $this->parameter('action');
        return is_string($value) ? (EventAlertAction::tryFrom($value) ?? $value) : null;
    }

    /**
     * Returns the trigger parameters object for its type, null if it is missing
     */
    public function trigger(): mixed
    {
        $trigger = $this->parameter('trigger');
        if (!is_array($trigger)) {
            return null;
        }
        return match ($trigger['@type'] ?? null) {
            'AbsoluteTrigger' => new EventNotificationTriggerAbsoluteParameters($trigger),
            'OffsetTrigger' => new EventNotificationTriggerRelativeParameters($trigger),
            default => new EventNotificationTriggerUnknownParameters($trigger),
        };
    }

    public function acknowledged(): DateTimeImmutable|null
    {
        return ResponseDate::utc($this->parameter('acknowledged'));
    }
}
