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

    public function full(string|null $value): static
    {
        $this->parameter('full', $value);
        return $this;
    }

    /**
     * Get or append an address component, or clear the entire list
     *
     * @param int|null $index Entry index or null to append
     * @param bool $clear
     * @return ($clear is true ? static : ContactComponentParameters)
     */
    public function components(?int $index = null, bool $clear = false): ContactComponentParameters|static
    {
        if ($clear) {
            return $this->parameter('components', null);
        }

        if (!isset($this->_parameters->components)) {
            $this->parameter('components', []);
        }
        if ($index) {
            if (!isset($this->_parameters->components[$index])) {
                $this->_parameters->components[$index] = new \stdClass();
            }
            return new ContactComponentParameters($this->_parameters->components[$index]);
        } else {
            $this->_parameters->components[] = new \stdClass();
            return new ContactComponentParameters(
                $this->_parameters->components[array_key_last($this->_parameters->components)]
            );
        }
    }

    public function context(ContactContext|string ...$value): static
    {
        $collection = [];
        foreach ($value as $entry) {
            $collection[$entry instanceof ContactContext ? $entry->value : $entry] = true;
        }
        $this->parameter('contexts', (object)$collection);
        return $this;
    }

    public function separator(string|null $value): static
    {
        $this->parameter('defaultSeparator', $value);
        return $this;
    }

    public function ordered(bool|null $value): static
    {
        $this->parameter('isOrdered', $value);
        return $this;
    }

    public function country(string|null $value): static
    {
        $this->parameter('countryCode', $value);
        return $this;
    }

    public function coordinates(float $latitude, float $longitude): static
    {
        $this->parameter('coordinates', "geo:$latitude,$longitude");
        return $this;
    }

    public function timeZone(DateTimeZone|null $value): static
    {
        $this->parameter('timeZone', $value?->getName());
        return $this;
    }

    public function phoneticScript(string|null $value): static
    {
        $this->parameter('phoneticScript', $value);
        return $this;
    }

    public function phoneticSystem(ContactPhoneticSystem|string|null $value): static
    {
        $this->parameter('phoneticSystem', $value instanceof ContactPhoneticSystem ? $value->value : $value);
        return $this;
    }

    public function coordinatesUri(string|null $value): static
    {
        $this->parameter('coordinates', $value);
        return $this;
    }

    public function priority(int|null $value): static
    {
        $this->parameter('pref', $value);
        return $this;
    }
}
