<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use DateTimeInterface;
use JmapClient\Enums\Tasks\TaskNotificationType;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestFilter;

class TaskNotificationFilter extends RequestFilter
{
    /**
     * Notifications created on or after this date
     */
    public function after(DateTimeInterface $value): static
    {
        $this->condition('after', RequestDate::utc($value));

        return $this;
    }

    /**
     * Notifications created before this date
     */
    public function before(DateTimeInterface $value): static
    {
        $this->condition('before', RequestDate::utc($value));

        return $this;
    }

    public function type(TaskNotificationType|string $value): static
    {
        $this->condition('type', $value instanceof TaskNotificationType ? $value->value : $value);

        return $this;
    }

    /**
     * Notifications about one of the given tasks
     */
    public function tasks(string ...$value): static
    {
        $this->condition('taskIds', $value);

        return $this;
    }
}
