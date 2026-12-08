<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use DateTimeImmutable;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Responses\Calendar\EventParticipantParameters;
use JmapClient\Responses\ResponseDate;

/**
 * Task participant, a participant with the progress properties only tasks allow
 */
class TaskParticipantParameters extends EventParticipantParameters
{
    /**
     * @return TaskProgress|string|null a progress this library does not know is returned as a string
     */
    public function progress(): TaskProgress|string|null
    {
        $value = $this->parameter('progress');
        return is_string($value) ? (TaskProgress::tryFrom($value) ?? $value) : null;
    }

    public function percentComplete(): int|null
    {
        $value = $this->parameter('percentComplete');
        return is_int($value) ? $value : null;
    }

    public function progressUpdated(): DateTimeImmutable|null
    {
        return ResponseDate::utc($this->parameter('progressUpdated'));
    }
}
