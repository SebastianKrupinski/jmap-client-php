<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use JmapClient\Enums\Calendar\EventRelativeTo;
use JmapClient\Requests\RequestParameters;

class EventPhysicalLocationParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Location');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function label(string|null $value): static
    {
        $this->parameter('name', $value);
        return $this;
    }

    public function description(string|null $value): static
    {
        $this->parameter('description', $value);
        return $this;
    }

    public function timezone(string|null $value): static
    {
        $this->parameter('timeZone', $value);
        return $this;
    }

    public function coordinates(string|null $value): static
    {
        $this->parameter('coordinates', $value);
        return $this;
    }

    public function attributes(string ...$value): static
    {
        $collection = [];
        foreach ($value as $entry) {
            $collection[$entry] = true;
        }
        $this->parameter('locationTypes', (object)$collection);
        return $this;
    }

    public function links(array $value): static
    {
        // @todo Implement this method
        return $this;
    }

    public function relative(EventRelativeTo|string|null $value): static
    {
        $this->parameter('relativeTo', $value instanceof EventRelativeTo ? $value->value : $value);
        return $this;
    }
}
