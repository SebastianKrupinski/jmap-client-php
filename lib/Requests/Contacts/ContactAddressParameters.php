<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use DateTimeZone;
use JmapClient\Enums\Contacts\ContactContext;
use JmapClient\Enums\Contacts\ContactPhoneticSystem;
use JmapClient\Requests\RequestParameters;

class ContactAddressParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Address');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function full(string|null $value = null): static
    {
        $this->parameter('full', $value);
        return $this;
    }

    /**
     * Append or select a component, or clear the list
     *
     * @param int|bool|null $index True to append, an existing index to select, or null to clear
     * @return ($index is null ? static : ContactComponentParameters)
     */
    public function components(int|bool|null $index = null): ContactComponentParameters|static
    {
        if ($index === null) {
            return $this->parameter('components', null);
        }

        $index = $this->parameterIndex('components', $index);
        return new ContactComponentParameters($this->_parameters->components[$index]);
    }

    public function context(ContactContext|string ...$value): static
    {
        return $this->parameterSet('contexts', $value);
    }

    public function separator(string|null $value = null): static
    {
        $this->parameter('defaultSeparator', $value);
        return $this;
    }

    public function ordered(bool|null $value = null): static
    {
        $this->parameter('isOrdered', $value);
        return $this;
    }

    public function country(string|null $value = null): static
    {
        $this->parameter('countryCode', $value);
        return $this;
    }

    public function coordinates(float $latitude, float $longitude): static
    {
        $this->parameter('coordinates', "geo:$latitude,$longitude");
        return $this;
    }

    public function timeZone(DateTimeZone|null $value = null): static
    {
        $this->parameter('timeZone', $value?->getName());
        return $this;
    }

    public function phoneticScript(string|null $value = null): static
    {
        $this->parameter('phoneticScript', $value);
        return $this;
    }

    public function phoneticSystem(ContactPhoneticSystem|string|null $value = null): static
    {
        $this->parameter('phoneticSystem', $value instanceof ContactPhoneticSystem ? $value->value : $value);
        return $this;
    }

    public function coordinatesUri(string|null $value = null): static
    {
        $this->parameter('coordinates', $value);
        return $this;
    }

    public function priority(int|null $value = null): static
    {
        $this->parameter('pref', $value);
        return $this;
    }
}
