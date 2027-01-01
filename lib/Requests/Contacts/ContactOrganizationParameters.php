<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use JmapClient\Enums\Contacts\ContactContext;
use JmapClient\Requests\RequestParameters;

class ContactOrganizationParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Organization');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function context(ContactContext|string ...$value): static
    {
        return $this->parameterSet('contexts', $value);
    }

    public function name(string|null $value = null): static
    {
        $this->parameter('name', $value);
        return $this;
    }

    public function sorting(string|null $value = null): static
    {
        $this->parameter('sortAs', $value);
        return $this;
    }

    /**
     * Append or select an organizational unit, or clear the list
     *
     * @param int|bool|null $id True to append, an existing index to select, or null to clear
     * @return ($id is null ? static : ContactOrganizationUnitParameters)
     */
    public function units(int|bool|null $id = null): ContactOrganizationUnitParameters|static
    {
        if ($id === null) {
            return $this->parameter('units', null);
        }

        $id = $this->parameterIndex('units', $id);
        return new ContactOrganizationUnitParameters($this->_parameters->units[$id]);
    }
}
