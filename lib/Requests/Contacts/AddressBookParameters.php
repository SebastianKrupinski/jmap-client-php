<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use JmapClient\Requests\RequestParameters;

class AddressBookParameters extends RequestParameters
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

    public function default(bool $value): static
    {
        $this->parameter('isDefault', $value);
        return $this;
    }

    /**
     * Get or create a sharee, or clear all shares with null
     *
     * @param string|null $id Principal ID
     * @param AddressBookPermissions|null $permissions Optional rights to bind
     * @return ($id is null ? static : AddressBookPermissions)
     */
    public function sharees(string|null $id = null, ?AddressBookPermissions $permissions = null): AddressBookPermissions|static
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
        return new AddressBookPermissions($this->_parameters->shareWith->$id);
    }
}
