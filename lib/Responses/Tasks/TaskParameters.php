<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use DateTimeImmutable;
use JmapClient\Responses\Calendar\EventRecurrenceRuleParameters;
use JmapClient\Responses\ResponseDate;

/**
 * Task object (draft-ietf-jmap-tasks-07 Section 4)
 */
class TaskParameters extends TaskCommonParameters
{
    /* Metadata Properties */

    public function type(): string|null
    {
        return $this->parameter('@type');
    }

    public function in(): array|null
    {
        return $this->parameterKeys('taskListIds');
    }

    public function id(): string|null
    {
        return $this->parameter('id');
    }

    public function uid(): string|null
    {
        return $this->parameter('uid');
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
     * Id of the stored task an expanded occurrence comes from, null for stored tasks
     */
    public function baseTaskId(): string|null
    {
        return $this->parameter('baseTaskId');
    }

    /**
     * Position of the task among others (sortOrder)
     */
    public function order(): int|null
    {
        $value = $this->parameter('sortOrder');
        return is_int($value) ? $value : null;
    }

    public function useDefaultAlerts(): bool
    {
        return $this->parameter('useDefaultAlerts') === true;
    }

    /* Scheduling Properties */

    public function recurrenceRule(): EventRecurrenceRuleParameters|null
    {
        $value = $this->parameter('recurrenceRule');
        return is_array($value) ? new EventRecurrenceRuleParameters($value) : null;
    }

    /**
     * Recurrence id of an expanded occurrence, in the time zone of the task
     */
    public function recurrenceId(): DateTimeImmutable|null
    {
        return ResponseDate::local($this->parameter('recurrenceId'), $this->parameter('timeZone'));
    }

    /**
     * @return array<string,TaskMutationParameters> overrides keyed by recurrence id
     */
    public function recurrenceMutations(): array
    {
        return $this->map('recurrenceOverrides', TaskMutationParameters::class);
    }
}
