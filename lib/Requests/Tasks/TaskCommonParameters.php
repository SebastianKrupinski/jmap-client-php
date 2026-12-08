<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use DateInterval;
use DateTimeInterface;
use InvalidArgumentException;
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

    public function sequence(int $value): static
    {
        $this->parameter('sequence', $value);
        return $this;
    }

    /**
     * Relate the task to another object by its uid
     *
     * @param string $uid uid of the related object
     * @param string ...$relations relation types such as "parent", "child", "first", "next"
     */
    public function relation(string $uid, string ...$relations): static
    {
        $relation = (object)['@type' => 'Relation'];
        if ($relations !== []) {
            $relation->relation = (object)array_fill_keys($relations, true);
        }
        $this->parameterStructured('relatedTo', $uid, $relation);
        return $this;
    }

    /* Scheduling Properties */

    public function starts(DateTimeInterface $value): static
    {
        $this->parameter('start', RequestDate::local($value));
        return $this;
    }

    public function due(DateTimeInterface $value): static
    {
        $this->parameter('due', RequestDate::local($value));
        return $this;
    }

    /**
     * Set the estimated duration, years and months are only accepted on intervals made by DateTime::diff()
     */
    public function estimatedDuration(DateInterval $value): static
    {
        $this->parameter('estimatedDuration', self::duration($value));
        return $this;
    }

    public function timezone(string $value): static
    {
        $this->parameter('timeZone', $value);
        return $this;
    }

    public function timeless(bool $value): static
    {
        $this->parameter('showWithoutTime', $value);
        return $this;
    }

    public function percentComplete(int $value): static
    {
        $this->parameter('percentComplete', $value);
        return $this;
    }

    public function progress(TaskProgress|string $value): static
    {
        $this->parameter('progress', $value instanceof TaskProgress ? $value->value : $value);
        return $this;
    }

    public function progressUpdated(DateTimeInterface $value): static
    {
        $this->parameter('progressUpdated', RequestDate::utc($value));
        return $this;
    }

    public function priority(int $value): static
    {
        $this->parameter('priority', $value);
        return $this;
    }

    public function privacy(EventPrivacy|string $value): static
    {
        $this->parameter('privacy', $value instanceof EventPrivacy ? $value->value : $value);
        return $this;
    }

    public function participants(string $id): TaskParticipantParameters
    {
        if (!isset($this->_parameters->participants?->$id)) {
            $this->parameterStructured('participants', $id, new \stdClass());
        }
        return new TaskParticipantParameters($this->_parameters->participants->$id);
    }

    /* What Properties */

    public function label(string $value): static
    {
        $this->parameter('title', $value);
        return $this;
    }

    public function descriptionContents(string $value): static
    {
        $this->parameter('description', $value);
        return $this;
    }

    public function descriptionType(string $value): static
    {
        $this->parameter('descriptionContentType', $value);
        return $this;
    }

    /* Where Properties */

    public function physicalLocations(string $id): EventPhysicalLocationParameters
    {
        if (!isset($this->_parameters->locations?->$id)) {
            $this->parameterStructured('locations', $id, new \stdClass());
        }
        return new EventPhysicalLocationParameters($this->_parameters->locations->$id);
    }

    public function virtualLocations(string $id): EventVirtualLocationParameters
    {
        if (!isset($this->_parameters->virtualLocations?->$id)) {
            $this->parameterStructured('virtualLocations', $id, new \stdClass());
        }
        return new EventVirtualLocationParameters($this->_parameters->virtualLocations->$id);
    }

    /**
     * Get or create a link, attachments are links with the "enclosure" rel
     */
    public function links(string $id): TaskLinkParameters
    {
        if (!isset($this->_parameters->links?->$id)) {
            $this->parameterStructured('links', $id, new \stdClass());
        }
        return new TaskLinkParameters($this->_parameters->links->$id);
    }

    /* Localization Properties */

    public function locale(string $value): static
    {
        $this->parameter('locale', $value);
        return $this;
    }

    /* Categorization Properties */

    public function color(string $value): static
    {
        $this->parameter('color', $value);
        return $this;
    }

    public function categories(string ...$value): static
    {
        $this->parameter('categories', (object)array_fill_keys($value, true));
        return $this;
    }

    public function tags(string ...$value): static
    {
        $this->parameter('keywords', (object)array_fill_keys($value, true));
        return $this;
    }

    /* Notification Properties */

    public function notifications(string $id): EventNotificationParameters
    {
        if (!isset($this->_parameters->alerts?->$id)) {
            $this->parameterStructured('alerts', $id, new \stdClass());
        }
        return new EventNotificationParameters($this->_parameters->alerts->$id);
    }

    /**
     * Format an interval as a JSCalendar Duration, which has no years or months
     */
    protected static function duration(DateInterval $value): string
    {
        $days = $value->d;
        if ($value->y > 0 || $value->m > 0) {
            if ($value->days === false) {
                throw new InvalidArgumentException('A duration cannot hold years or months, give it in days');
            }
            $days = $value->days;
        }
        $time = ($value->h > 0 ? $value->h . 'H' : '') . ($value->i > 0 ? $value->i . 'M' : '') . ($value->s > 0 ? $value->s . 'S' : '');
        $duration = ($days > 0 ? $days . 'D' : '') . ($time !== '' ? 'T' . $time : '');

        return ($value->invert ? '-' : '') . 'P' . ($duration !== '' ? $duration : 'T0S');
    }
}
