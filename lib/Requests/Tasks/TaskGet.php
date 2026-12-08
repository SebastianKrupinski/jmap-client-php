<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use DateTimeInterface;
use DateTimeZone;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestGet;

class TaskGet extends RequestGet
{
    protected string $_space = 'urn:ietf:params:jmap:tasks';
    protected string $_class = 'Task';

    /**
     * Only return recurrence overrides before this date
     */
    public function recurrenceOverridesBefore(DateTimeInterface $value): static
    {
        $this->_command['recurrenceOverridesBefore'] = RequestDate::utc($value);

        return $this;
    }

    /**
     * Only return recurrence overrides on or after this date
     */
    public function recurrenceOverridesAfter(DateTimeInterface $value): static
    {
        $this->_command['recurrenceOverridesAfter'] = RequestDate::utc($value);

        return $this;
    }

    /**
     * Time zone of floating recurrence ids, used with the recurrence override limits
     */
    public function timezone(DateTimeZone $value): static
    {
        $this->_command['timeZone'] = $value->getName();

        return $this;
    }
}
