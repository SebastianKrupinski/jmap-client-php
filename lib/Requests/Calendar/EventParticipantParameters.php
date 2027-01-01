<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use JmapClient\Enums\Calendar\EventParticipantKind;
use JmapClient\Enums\Calendar\EventParticipantRole;
use JmapClient\Enums\Calendar\EventParticipationStatus;
use JmapClient\Enums\Calendar\EventSendProtocol;
use JmapClient\Requests\RequestParameters;

class EventParticipantParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Participant');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function kind(EventParticipantKind|string|null $value = null): static
    {
        $this->parameter('kind', $value instanceof EventParticipantKind ? $value->value : $value);
        return $this;
    }

    public function name(string|null $value = null): static
    {
        $this->parameter('name', $value);
        return $this;
    }

    public function description(string|null $value = null): static
    {
        $this->parameter('description', $value);
        return $this;
    }

    public function address(string|null $value = null): static
    {
        $this->parameter('email', $value);
        return $this;
    }

    public function calendarAddress(string|null $value = null): static
    {
        $this->parameter('calendarAddress', $value);
        return $this;
    }

    public function send(EventSendProtocol|string|null $protocol = null, string|null $value = null): static
    {
        if ($protocol === null && $value === null) {
            return $this->parameter('sendTo', null);
        }
        if ($protocol === null || $value === null) {
            throw new \InvalidArgumentException('A protocol and address are both required.');
        }

        $this->parameterStructured('sendTo', $protocol instanceof EventSendProtocol ? $protocol->value : $protocol, $value);
        return $this;
    }

    public function status(EventParticipationStatus|string|null $value = null): static
    {
        $this->parameter('participationStatus', $value instanceof EventParticipationStatus ? $value->value : $value);
        return $this;
    }

    public function comment(string|null $value = null): static
    {
        $this->parameter('participationComment', $value);
        return $this;
    }

    /**
     * Set the role, requires a calendar address
     */
    public function role(EventParticipantRole|string|null $value = null): static
    {
        $this->parameter('role', $value instanceof EventParticipantRole ? $value->value : $value);
        return $this;
    }

    /**
     * Set whether the participant owns the event, requires a calendar address
     */
    public function owner(bool|null $value = null): static
    {
        $this->parameter('isOwner', $value);
        return $this;
    }
}
