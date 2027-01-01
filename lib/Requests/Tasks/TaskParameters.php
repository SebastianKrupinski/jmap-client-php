<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use DateTimeInterface;
use JmapClient\Requests\Calendar\EventRecurrenceRuleParameters;
use JmapClient\Requests\RequestDate;

/**
 * Task object (draft-ietf-jmap-tasks-07 Section 4)
 */
class TaskParameters extends TaskCommonParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Task');
    }

    /**
     * Set the JSCalendar type of the object, "Task"
     */
    public function type(string $value): static
    {
        $this->parameter('@type', $value);

        return $this;
    }

    /* Metadata Properties */

    /**
     * Add a task list the task belongs to (taskListIds)
     */
    public function in(string $value): static
    {
        $this->parameterStructured('taskListIds', $value, true);

        return $this;
    }

    public function uid(string $value): static
    {
        $this->parameter('uid', $value);

        return $this;
    }

    public function created(DateTimeInterface|null $value): static
    {
        $this->parameter('created', $value === null ? null : RequestDate::utc($value));

        return $this;
    }

    public function updated(DateTimeInterface $value): static
    {
        $this->parameter('updated', RequestDate::utc($value));

        return $this;
    }

    /**
     * Set the position of the task among others (sortOrder)
     */
    public function order(int|null $value): static
    {
        $this->parameter('sortOrder', $value);

        return $this;
    }

    /**
     * Use the default alerts of the task list in place of the task's own
     */
    public function useDefaultAlerts(bool|null $value): static
    {
        $this->parameter('useDefaultAlerts', $value);

        return $this;
    }

    /* Scheduling Properties */

    /**
     * Get or create the recurrence rule, or clear it
     *
     * @param bool $clear
     * @return ($clear is true ? static : EventRecurrenceRuleParameters)
     */
    public function recurrenceRule(bool $clear = false): EventRecurrenceRuleParameters|static
    {
        if ($clear) {
            return $this->parameter('recurrenceRule', null);
        }

        if (!isset($this->_parameters->recurrenceRule)) {
            $this->_parameters->recurrenceRule = new \stdClass();
        }

        return new EventRecurrenceRuleParameters($this->_parameters->recurrenceRule);
    }

    /**
     * Get or create an occurrence override, or clear all overrides with null
     *
     * @param DateTimeInterface|null $date Local start time of the occurrence
     * @param TaskMutationParameters|null $object Optional override to bind
     * @return ($date is null ? static : TaskMutationParameters)
     */
    public function recurrenceMutations(DateTimeInterface|null $date, ?TaskMutationParameters $object = null): TaskMutationParameters|static
    {
        if ($date === null) {
            return $this->parameter('recurrenceOverrides', null);
        }

        $id = RequestDate::local($date);
        if (!isset($this->_parameters->recurrenceOverrides->$id)) {
            $this->parameterStructured('recurrenceOverrides', $id, new \stdClass());
        }
        if ($object !== null) {
            $object->bind($this->_parameters->recurrenceOverrides->$id);
        }

        return new TaskMutationParameters($this->_parameters->recurrenceOverrides->$id);
    }
}
