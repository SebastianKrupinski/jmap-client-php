<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use DateTimeInterface;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Requests\Calendar\EventParticipantParameters;
use JmapClient\Requests\RequestDate;

/**
 * Task participant, a participant with the progress properties only tasks allow
 */
class TaskParticipantParameters extends EventParticipantParameters
{
    public function progress(TaskProgress|string $value): static
    {
        $this->parameter('progress', $value instanceof TaskProgress ? $value->value : $value);
        return $this;
    }

    public function percentComplete(int $value): static
    {
        $this->parameter('percentComplete', $value);
        return $this;
    }

    public function progressUpdated(DateTimeInterface $value): static
    {
        $this->parameter('progressUpdated', RequestDate::utc($value));
        return $this;
    }
}
