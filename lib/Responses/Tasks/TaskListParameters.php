<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use JmapClient\Responses\Calendar\EventNotificationParameters;
use JmapClient\Responses\ResponseParameters;

/**
 * TaskList object (draft-ietf-jmap-tasks-07 Section 3)
 */
class TaskListParameters extends ResponseParameters
{
    public function id(): string|null
    {
        return $this->parameter('id');
    }

    public function label(): string|null
    {
        return $this->parameter('name');
    }

    public function description(): string|null
    {
        return $this->parameter('description');
    }

    public function color(): string|null
    {
        return $this->parameter('color');
    }

    public function priority(): int|null
    {
        return $this->parameter('sortOrder');
    }

    public function subscribed(): bool|null
    {
        return $this->parameter('isSubscribed');
    }

    public function visible(): bool|null
    {
        return $this->parameter('isVisible');
    }

    public function default(): bool|null
    {
        return $this->parameter('isDefault');
    }

    public function timezone(): string|null
    {
        return $this->parameter('timeZone');
    }

    /**
     * @return array<string,TaskListPermissions>|null rights keyed by the principal id of each sharee
     */
    public function sharees(): array|null
    {
        $value = $this->parameter('shareWith');
        if ($value === null) {
            return null;
        }
        $collection = [];
        foreach ((array)$value as $id => $rights) {
            $collection[(string)$id] = new TaskListPermissions((array)$rights);
        }
        return $collection;
    }

    public function rights(): TaskListPermissions|null
    {
        $rights = $this->parameter('myRights');
        if ($rights === null) {
            return null;
        }
        return new TaskListPermissions((array)$rights);
    }

    /**
     * @return array<string,EventNotificationParameters>|null
     */
    public function defaultAlertsWithTime(): array|null
    {
        return $this->alerts('defaultAlertsWithTime');
    }

    /**
     * @return array<string,EventNotificationParameters>|null
     */
    public function defaultAlertsWithoutTime(): array|null
    {
        return $this->alerts('defaultAlertsWithoutTime');
    }

    private function alerts(string $name): array|null
    {
        $value = $this->parameter($name);
        if ($value === null) {
            return null;
        }
        $collection = [];
        foreach ((array)$value as $id => $alert) {
            $collection[(string)$id] = new EventNotificationParameters((array)$alert);
        }
        return $collection;
    }
}
