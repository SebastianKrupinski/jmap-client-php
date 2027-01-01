<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use DateInterval;
use DateTimeInterface;
use JmapClient\Enums\Calendar\EventAvailability;
use JmapClient\Enums\Calendar\EventPrivacy;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class EventCommonParameters extends RequestParameters
{
    /* Metadata Properties */

    public function sequence(int|null $value): static
    {
        $this->parameter('sequence', $value);
        return $this;
    }

    /**
     * Add a related UID or clear all relations with null
     */
    public function relation(string|null $value): static
    {
        if ($value === null) {
            return $this->parameter('relatedTo', null);
        }

        $this->parameterStructured('relatedTo', $value, true);
        return $this;
    }

    /* Scheduling Properties */

    public function starts(DateTimeInterface $value): static
    {
        $this->parameter('start', RequestDate::local($value));
        return $this;
    }

    /**
     * Set the duration, years and months are only accepted on intervals made by DateTime::diff()
     */
    public function duration(DateInterval|null $value): static
    {
        $this->parameter('duration', $value === null ? null : RequestDate::duration($value));
        return $this;
    }

    public function timezone(string|null $value): static
    {
        $this->parameter('timeZone', $value);
        return $this;
    }

    public function timeless(bool|null $value): static
    {
        $this->parameter('showWithoutTime', $value);
        return $this;
    }

    public function priority(int|null $value): static
    {
        $this->parameter('priority', $value);
        return $this;
    }

    public function privacy(EventPrivacy|string|null $value): static
    {
        $this->parameter('privacy', $value instanceof EventPrivacy ? $value->value : $value);
        return $this;
    }

    public function availability(EventAvailability|string|null $value): static
    {
        $this->parameter('freeBusyStatus', $value instanceof EventAvailability ? $value->value : $value);
        return $this;
    }

    /**
     * Set the sender email address, requires an organizer on the event
     */
    public function sender(string|null $value): static
    {
        $this->parameter('sentBy', $value);
        return $this;
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : EventParticipantParameters)
     */
    public function participants(string|null $id): EventParticipantParameters|static
    {
        if ($id === null) {
            return $this->parameter('participants', null);
        }

        if (!isset($this->_parameters->participants?->$id)) {
            $this->parameterStructured('participants', $id, new \stdClass());
        }
        return new EventParticipantParameters($this->_parameters->participants->$id);
    }

    /* What Properties */

    public function label(string|null $value): static
    {
        $this->parameter('title', $value);
        return $this;
    }

    public function descriptionContents(string|null $value): static
    {
        $this->parameter('description', $value);
        return $this;
    }

    public function descriptionType(string|null $value): static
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
    public function physicalLocations(string|null $id): EventPhysicalLocationParameters|static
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
    public function virtualLocations(string|null $id): EventVirtualLocationParameters|static
    {
        if ($id === null) {
            return $this->parameter('virtualLocations', null);
        }

        if (!isset($this->_parameters->virtualLocations?->$id)) {
            $this->parameterStructured('virtualLocations', $id, new \stdClass());
        }
        return new EventVirtualLocationParameters($this->_parameters->virtualLocations->$id);
    }

    public function links(string ...$value): static
    {
        // @todo Implement
        return $this;
    }

    /* Localization Properties */

    public function locale(string|null $value): static
    {
        $this->parameter('locale', $value);
        return $this;
    }

    public function localizations(object ...$value): static
    {
        // @todo Implement
        return $this;
    }

    /* Categorization Properties */

    public function color(string|null $value): static
    {
        $this->parameter('color', $value);
        return $this;
    }

    public function categories(string ...$value): static
    {
        $collection = [];
        foreach ($value as $entry) {
            $collection[$entry] = true;
        }
        $this->parameter('categories', (object)$collection);
        return $this;
    }

    public function tags(string ...$value): static
    {
        $collection = [];
        foreach ($value as $entry) {
            $collection[$entry] = true;
        }
        $this->parameter('keywords', (object)$collection);
        return $this;
    }

    /* Notification Properties */

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : EventNotificationParameters)
     */
    public function notifications(string|null $id): EventNotificationParameters|static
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
