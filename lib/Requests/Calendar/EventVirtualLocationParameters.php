<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use JmapClient\Enums\Calendar\EventVirtualFeature;
use JmapClient\Requests\RequestParameters;

class EventVirtualLocationParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'VirtualLocation');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function label(string|null $value = null): static
    {
        $this->parameter('name', $value);
        return $this;
    }

    public function description(string|null $value = null): static
    {
        $this->parameter('description', $value);
        return $this;
    }

    public function location(string $value): static
    {
        $this->parameter('uri', $value);
        return $this;
    }

    public function attributes(EventVirtualFeature|string ...$value): static
    {
        return $this->parameterSet('features', $value);
    }
}
