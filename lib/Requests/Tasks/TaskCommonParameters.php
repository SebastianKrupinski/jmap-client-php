<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use DateInterval;
use DateTimeInterface;
use JmapClient\Enums\Calendar\EventPrivacy;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Requests\Calendar\EventNotificationParameters;
use JmapClient\Requests\Calendar\EventPhysicalLocationParameters;
use JmapClient\Requests\Calendar\EventVirtualLocationParameters;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

/**
 * JSCalendar Task properties shared by a task and its recurrence overrides
 */
class TaskCommonParameters extends RequestParameters
{
    /* Metadata Properties */

    public function sequence(int|null $value = null): static
    {
        $this->parameter('sequence', $value);
        return $this;
    }

    /**
     * Add a related UID or clear all relations with null
     *
     * @param string|null $uid UID of the related object
     * @param string ...$relations relation types such as "parent", "child", "first", "next"
     */
    public function relation(string|null $uid = null, string ...$relations): static
    {
        if ($uid === null) {
            return $this->parameter('relatedTo', null);
        }

        $relation = (object)['@type' => 'Relation'];
        if ($relations !== []) {
            $relation->relation = (object)array_fill_keys($relations, true);
        }
        $this->parameterStructured('relatedTo', $uid, $relation);
        return $this;
    }

    /* Scheduling Properties */

    public function starts(DateTimeInterface|null $value = null): static
    {
        $this->parameter('start', $value === null ? null : RequestDate::local($value));
        return $this;
    }

    public function due(DateTimeInterface|null $value = null): static
    {
        $this->parameter('due', $value === null ? null : RequestDate::local($value));
        return $this;
    }

    /**
     * Set the estimated duration, years and months are only accepted on intervals made by DateTime::diff()
     */
    public function estimatedDuration(DateInterval|null $value = null): static
    {
        $this->parameter('estimatedDuration', $value === null ? null : RequestDate::duration($value));
        return $this;
    }

    public function timezone(string|null $value = null): static
    {
        $this->parameter('timeZone', $value);
        return $this;
    }

    public function timeless(bool|null $value = null): static
    {
        $this->parameter('showWithoutTime', $value);
        return $this;
    }

    public function percentComplete(int|null $value = null): static
    {
        $this->parameter('percentComplete', $value);
        return $this;
    }

    public function progress(TaskProgress|string|null $value = null): static
    {
        $this->parameter('progress', $value instanceof TaskProgress ? $value->value : $value);
        return $this;
    }

    public function progressUpdated(DateTimeInterface|null $value = null): static
    {
        $this->parameter('progressUpdated', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    public function priority(int|null $value = null): static
    {
        $this->parameter('priority', $value);
        return $this;
    }

    public function privacy(EventPrivacy|string|null $value = null): static
    {
        $this->parameter('privacy', $value instanceof EventPrivacy ? $value->value : $value);
        return $this;
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : TaskParticipantParameters)
     */
    public function participants(string|null $id = null): TaskParticipantParameters|static
    {
        if ($id === null) {
            return $this->parameter('participants', null);
        }

        if (!isset($this->_parameters->participants?->$id)) {
            $this->parameterStructured('participants', $id, new \stdClass());
        }
        return new TaskParticipantParameters($this->_parameters->participants->$id);
    }

    /* What Properties */

    public function label(string|null $value = null): static
    {
        $this->parameter('title', $value);
        return $this;
    }

    public function descriptionContents(string|null $value = null): static
    {
        $this->parameter('description', $value);
        return $this;
    }

    public function descriptionType(string|null $value = null): static
    {
        $this->parameter('descriptionContentType', $value);
        return $this;
    }

    /* Where Properties */

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : EventPhysicalLocationParameters)
     */
    public function physicalLocations(string|null $id = null): EventPhysicalLocationParameters|static
    {
        if ($id === null) {
            return $this->parameter('locations', null);
        }

        if (!isset($this->_parameters->locations?->$id)) {
            $this->parameterStructured('locations', $id, new \stdClass());
        }
        return new EventPhysicalLocationParameters($this->_parameters->locations->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : EventVirtualLocationParameters)
     */
    public function virtualLocations(string|null $id = null): EventVirtualLocationParameters|static
    {
        if ($id === null) {
            return $this->parameter('virtualLocations', null);
        }

        if (!isset($this->_parameters->virtualLocations?->$id)) {
            $this->parameterStructured('virtualLocations', $id, new \stdClass());
        }
        return new EventVirtualLocationParameters($this->_parameters->virtualLocations->$id);
    }

    /**
     * Get or create a link, or clear all links including attachments with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : TaskLinkParameters)
     */
    public function links(string|null $id = null): TaskLinkParameters|static
    {
        if ($id === null) {
            return $this->parameter('links', null);
        }

        if (!isset($this->_parameters->links?->$id)) {
            $this->parameterStructured('links', $id, new \stdClass());
        }
        return new TaskLinkParameters($this->_parameters->links->$id);
    }

    /* Localization Properties */

    public function locale(string|null $value = null): static
    {
        $this->parameter('locale', $value);
        return $this;
    }

    /* Categorization Properties */

    public function color(string|null $value = null): static
    {
        $this->parameter('color', $value);
        return $this;
    }

    public function categories(string ...$value): static
    {
        return $this->parameterSet('categories', $value);
    }

    public function tags(string ...$value): static
    {
        return $this->parameterSet('keywords', $value);
    }

    /* Notification Properties */

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : EventNotificationParameters)
     */
    public function notifications(string|null $id = null): EventNotificationParameters|static
    {
        if ($id === null) {
            return $this->parameter('alerts', null);
        }

        if (!isset($this->_parameters->alerts?->$id)) {
            $this->parameterStructured('alerts', $id, new \stdClass());
        }
        return new EventNotificationParameters($this->_parameters->alerts->$id);
    }
}
