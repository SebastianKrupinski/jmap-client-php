<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use DateTimeImmutable;
use JmapClient\Enums\Tasks\TaskNotificationType;
use JmapClient\Responses\ResponseDate;
use JmapClient\Responses\ResponseParameters;

/**
 * TaskNotification object (draft-ietf-jmap-tasks-07 Section 6)
 */
class TaskNotificationParameters extends ResponseParameters
{
    public function id(): string|null
    {
        return $this->parameter('id');
    }

    public function created(): DateTimeImmutable|null
    {
        return ResponseDate::utc($this->parameter('created'));
    }

    /**
     * @return array{name: string|null, email: string|null, principalId: string|null}|null who made the change
     */
    public function changedBy(): array|null
    {
        $value = $this->parameter('changedBy');
        if (!is_array($value)) {
            return null;
        }
        return [
            'name' => $value['name'] ?? null,
            'email' => $value['email'] ?? null,
            'principalId' => $value['principalId'] ?? null,
        ];
    }

    /**
     * @return TaskNotificationType|string|null a type this library does not know is returned as a string
     */
    public function type(): TaskNotificationType|string|null
    {
        $value = $this->parameter('type');
        return is_string($value) ? (TaskNotificationType::tryFrom($value) ?? $value) : null;
    }

    public function taskId(): string|null
    {
        return $this->parameter('taskId');
    }

    /**
     * The task after it was created, or before it was updated or destroyed
     */
    public function task(): TaskParameters|null
    {
        $value = $this->parameter('task');
        return is_array($value) ? new TaskParameters($value) : null;
    }

    /**
     * Patch of an updated task, from its state in task() to its new state
     *
     * @return array<string,mixed>|null
     */
    public function taskPatch(): array|null
    {
        $value = $this->parameter('taskPatch');
        return is_array($value) ? $value : null;
    }
}
