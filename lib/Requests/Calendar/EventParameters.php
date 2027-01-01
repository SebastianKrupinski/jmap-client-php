<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use DateTimeInterface;
use JmapClient\Enums\Calendar\EventMethod;
use JmapClient\Requests\RequestDate;

/**
 * EventParameters class for building JMAP Calendar Event objects
 *
 * @package JmapClient\Requests\Calendar
 */
class EventParameters extends EventCommonParameters
{
    /**
     * Constructor
     *
     * @param object|null $parameters Reference to a parameters object to bind to
     */
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Event');
    }

    /**
     * Set the type of the calendar object
     *
     * @param string $value The type value (e.g., 'Event')
     * @return static Returns the current instance for method chaining
     */
    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    /* Metadata Properties */

    /**
     * Set the calendar ID(s) that the event belongs to
     *
     * @param string $value The calendar ID
     * @return self Returns the current instance for method chaining
     */
    public function in(string $value): static
    {
        $this->parameterStructured('calendarIds', $value, true);
        return $this;
    }

    /**
     * Set the unique identifier (UID) for the event
     *
     * @param string $value The UID value
     * @return self Returns the current instance for method chaining
     */
    public function uid(string $value): static
    {
        $this->parameter('uid', $value);
        return $this;
    }

    /**
     * Set the method property for the event (e.g., REQUEST, PUBLISH, CANCEL)
     *
     * @param EventMethod $value The method value
     * @return self Returns the current instance for method chaining
     */
    public function method(EventMethod $value): static
    {
        $this->parameter('method', $value->value);
        return $this;
    }

    /**
     * Set the creation date and time for the event
     *
     * @param DateTimeInterface|null $value The creation date/time
     * @return self Returns the current instance for method chaining
     */
    public function created(DateTimeInterface|null $value = null): static
    {
        $this->parameter('created', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    /**
     * Set the last updated date and time for the event
     *
     * @param DateTimeInterface $value The update date/time
     * @return self Returns the current instance for method chaining
     */
    public function updated(DateTimeInterface $value): static
    {
        $this->parameter('updated', RequestDate::utc($value));
        return $this;
    }

    /* Scheduling Properties */

    /**
     * Set the calendar address of the organizer (e.g., mailto:jane@example.com)
     *
     * @param string|null $value The calendar address URI
     * @return self Returns the current instance for method chaining
     */
    public function organizer(string|null $value = null): static
    {
        $this->parameter('organizerCalendarAddress', $value);
        return $this;
    }

    /**
     * Get or create the recurrence rule with true, or clear it
     *
     * @param bool $initialize
     * @return ($initialize is true ? EventRecurrenceRuleParameters : static)
     */
    public function recurrenceRule(bool $initialize = false): EventRecurrenceRuleParameters|static
    {
        if (!$initialize) {
            return $this->parameter('recurrenceRule', null);
        }

        if (!isset($this->_parameters->recurrenceRule)) {
            $this->parameter('recurrenceRule', new \stdClass());
        }

        return new EventRecurrenceRuleParameters($this->_parameters->recurrenceRule);
    }

    /**
     * Set exceptions/exclusions to the recurrence rule
     *
     * @param object ...$value One or more exclusion objects
     * @return self Returns the current instance for method chaining
     * @todo Implement this method
     */
    public function recurrenceExclusions(object ...$value): static
    {
        // @todo Implement this method
        return $this;
    }

    /**
     * Get or create an occurrence override, or clear all overrides with null
     *
     * @param DateTimeInterface|null $date Local start time of the occurrence
     * @param EventMutationParameters|null $object Optional override to bind
     * @return ($date is null ? static : EventMutationParameters)
     */
    public function recurrenceMutations(DateTimeInterface|null $date = null, ?EventMutationParameters $object = null): EventMutationParameters|static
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
        return new EventMutationParameters($this->_parameters->recurrenceOverrides->$id);
    }
}
