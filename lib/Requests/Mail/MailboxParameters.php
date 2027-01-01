<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use JmapClient\Enums\Mail\MailboxRole;
use JmapClient\Requests\RequestParameters;

class MailboxParameters extends RequestParameters
{
    private const PARAMETER_LIST = ['parentId', 'name', 'role', 'sortOrder', 'isSubscribed', 'shareWith'];

    public function parametersRaw(array $value): static
    {
        $this->_parameters = (object) array_intersect_key($value, array_flip(self::PARAMETER_LIST));
        return $this;
    }

    public function in(string|null $value = null): static
    {
        $this->parameter('parentId', $value);
        return $this;
    }

    public function label(string $value): static
    {
        $this->parameter('name', $value);
        return $this;
    }

    public function role(MailboxRole|string|null $value = null): static
    {
        $this->parameter('role', $value instanceof MailboxRole ? $value->value : $value);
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

    /**
     * Get or create a sharee, or clear all shares with null
     *
     * @param string|null $id Principal ID
     * @param MailboxPermissions|null $permissions Optional rights to bind
     * @return ($id is null ? static : MailboxPermissions)
     */
    public function sharees(string|null $id = null, ?MailboxPermissions $permissions = null): MailboxPermissions|static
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
        return new MailboxPermissions($this->_parameters->shareWith->$id);
    }
}
