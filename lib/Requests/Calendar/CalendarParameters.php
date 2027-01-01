<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Calendar;

use JmapClient\Requests\RequestParameters;

class CalendarParameters extends RequestParameters
{
    public function label(string $value): static
    {
        $this->parameter('name', $value);
        return $this;
    }

    public function description(string|null $value = null): static
    {
        $this->parameter('description', $value);
        return $this;
    }

    public function color(string|null $value = null): static
    {
        $this->parameter('color', $value);
        return $this;
    }

    public function priority(int|null $value = null): static
    {
        $this->parameter('sortOrder', $value);
        return $this;
    }

    public function subscribed(bool $value): static
    {
        $this->parameter('isSubscribed', $value);
        return $this;
    }

    public function visible(bool|null $value = null): static
    {
        $this->parameter('isVisible', $value);
        return $this;
    }

    public function default(bool $value): static
    {
        $this->parameter('isDefault', $value);
        return $this;
    }

    public function timezone(string|null $value = null): static
    {
        $this->parameter('timeZone', $value);
        return $this;
    }

    /**
     * Get or create a sharee, or clear all shares with null
     *
     * @param string|null $id Principal ID
     * @param CalendarPermissions|null $permissions Optional rights to bind
     * @return ($id is null ? static : CalendarPermissions)
     */
    public function sharees(string|null $id = null, ?CalendarPermissions $permissions = null): CalendarPermissions|static
    {
        if ($id === null) {
            return $this->parameter('shareWith', null);
        }

        if (!isset($this->_parameters->shareWith) || !is_object($this->_parameters->shareWith)) {
            $this->_parameters->shareWith = new \stdClass();
        }
        if ($permissions !== null) {
            $permissions->bind($this->_parameters->shareWith->$id);
        } elseif (!isset($this->_parameters->shareWith->$id)) {
            $this->_parameters->shareWith->$id = new \stdClass();
        }
        return new CalendarPermissions($this->_parameters->shareWith->$id);
    }
}
