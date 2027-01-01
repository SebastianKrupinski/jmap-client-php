<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\Calendar\EventNotificationParameters;
use JmapClient\Requests\RequestParameters;

/**
 * TaskList object (draft-ietf-jmap-tasks-07 Section 3), isDefault is server-set, see TaskListSet::defaultOnSuccess()
 */
class TaskListParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
    }

    public function label(string $value): static
    {
        $this->parameter('name', $value);

        return $this;
    }

    public function description(string|null $value = null): static
    {
        $this->parameter('description', $value);

        return $this;
    }

    public function color(string|null $value = null): static
    {
        $this->parameter('color', $value);

        return $this;
    }

    public function priority(int|null $value = null): static
    {
        $this->parameter('sortOrder', $value);

        return $this;
    }

    public function subscribed(bool $value): static
    {
        $this->parameter('isSubscribed', $value);

        return $this;
    }

    public function visible(bool|null $value = null): static
    {
        $this->parameter('isVisible', $value);

        return $this;
    }

    public function timezone(string|null $value = null): static
    {
        $this->parameter('timeZone', $value);

        return $this;
    }

    /**
     * Get or create a sharee, or clear all shares with null
     *
     * @param string|null $id Principal ID
     * @param TaskListPermissions|null $permissions Optional rights to bind
     * @return ($id is null ? static : TaskListPermissions)
     */
    public function sharees(string|null $id = null, ?TaskListPermissions $permissions = null): TaskListPermissions|static
    {
        if ($id === null) {
            return $this->parameter('shareWith', null);
        }

        if (!isset($this->_parameters->shareWith) || !is_object($this->_parameters->shareWith)) {
            $this->_parameters->shareWith = new \stdClass();
        }
        if ($permissions !== null) {
            $permissions->bind($this->_parameters->shareWith->$id);
        } elseif (!isset($this->_parameters->shareWith->$id)) {
            $this->_parameters->shareWith->$id = new \stdClass();
        }

        return new TaskListPermissions($this->_parameters->shareWith->$id);
    }

    /**
     * Get or create a default alert with a relative trigger, or clear all such alerts with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : EventNotificationParameters)
     */
    public function defaultAlertsWithTime(string|null $id = null): EventNotificationParameters|static
    {
        if ($id === null) {
            return $this->parameter('defaultAlertsWithTime', null);
        }

        if (!isset($this->_parameters->defaultAlertsWithTime?->$id)) {
            $this->parameterStructured('defaultAlertsWithTime', $id, new \stdClass());
        }

        return new EventNotificationParameters($this->_parameters->defaultAlertsWithTime->$id);
    }

    /**
     * Get or create a default alert with a relative trigger, or clear all such alerts with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : EventNotificationParameters)
     */
    public function defaultAlertsWithoutTime(string|null $id = null): EventNotificationParameters|static
    {
        if ($id === null) {
            return $this->parameter('defaultAlertsWithoutTime', null);
        }

        if (!isset($this->_parameters->defaultAlertsWithoutTime?->$id)) {
            $this->parameterStructured('defaultAlertsWithoutTime', $id, new \stdClass());
        }

        return new EventNotificationParameters($this->_parameters->defaultAlertsWithoutTime->$id);
    }
}
