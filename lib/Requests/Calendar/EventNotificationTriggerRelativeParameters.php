<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use DateInterval;
use JmapClient\Enums\Calendar\EventRelativeTo;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class EventNotificationTriggerRelativeParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'OffsetTrigger');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function anchor(EventRelativeTo|null $value = null): static
    {
        $this->parameter('relativeTo', $value?->value);
        return $this;
    }

    /**
     * Set the offset, years and months are only accepted on intervals made by DateTime::diff()
     */
    public function offset(DateInterval $value): static
    {
        $this->parameter('offset', RequestDate::duration($value));
        return $this;
    }
}
