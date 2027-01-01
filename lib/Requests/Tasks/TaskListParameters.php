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

    public function description(string|null $value): static
    {
        $this->parameter('description', $value);

        return $this;
    }

    public function color(string|null $value): static
    {
        $this->parameter('color', $value);

        return $this;
    }

    public function priority(int|null $value): static
    {
        $this->parameter('sortOrder', $value);

        return $this;
    }

    public function subscribed(bool $value): static
    {
        $this->parameter('isSubscribed', $value);

        return $this;
    }

    public function visible(bool|null $value): static
    {
        $this->parameter('isVisible', $value);

        return $this;
    }

    public function timezone(string|null $value): static
    {
        $this->parameter('timeZone', $value);

        return $this;
    }

    /**
     * Get or create the rights of a sharee (shareWith)
     *
     * @param string $id principal id of the sharee
     * @param TaskListPermissions|null $permissions optional rights to bind
     */
    public function sharees(string $id, ?TaskListPermissions $permissions = null): TaskListPermissions
    {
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
     * Get or create a default alert for tasks with a time, its trigger must not be absolute
     */
    public function defaultAlertsWithTime(string $id): EventNotificationParameters
    {
        if (!isset($this->_parameters->defaultAlertsWithTime?->$id)) {
            $this->parameterStructured('defaultAlertsWithTime', $id, new \stdClass());
        }

        return new EventNotificationParameters($this->_parameters->defaultAlertsWithTime->$id);
    }

    /**
     * Get or create a default alert for tasks without a time, its trigger must not be absolute
     */
    public function defaultAlertsWithoutTime(string $id): EventNotificationParameters
    {
        if (!isset($this->_parameters->defaultAlertsWithoutTime?->$id)) {
            $this->parameterStructured('defaultAlertsWithoutTime', $id, new \stdClass());
        }

        return new EventNotificationParameters($this->_parameters->defaultAlertsWithoutTime->$id);
    }
}
