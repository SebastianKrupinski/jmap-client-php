<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Files;

use DateTimeInterface;
use JmapClient\Enums\Files\NodeKind;
use JmapClient\Enums\Files\NodeRole;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class NodeParameters extends RequestParameters
{
    private const PARAMETER_LIST = [
        '@type',
        'parentId',
        'blobId',
        'name',
        'mediaType',
        'target',
        'role',
        'created',
        'modified',
        'accessed',
        'executable',
        'isSubscribed',
        'shareWith',
        'metadata',
    ];

    public function parametersRaw(array $value): static
    {
        $this->_parameters = (object) array_intersect_key($value, array_flip(self::PARAMETER_LIST));
        return $this;
    }

    public function kind(NodeKind $value): static
    {
        $this->parameter('@type', $value->value);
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

    public function blob(string $value): static
    {
        $this->parameter('blobId', $value);
        return $this;
    }

    public function type(string|null $value = null): static
    {
        $this->parameter('mediaType', $value);
        return $this;
    }

    public function target(array $value): static
    {
        $this->parameter('target', $value);
        return $this;
    }

    public function role(NodeRole|string|null $value = null): static
    {
        $this->parameter('role', $value instanceof NodeRole ? $value->value : $value);
        return $this;
    }

    public function created(DateTimeInterface|null $value = null): static
    {
        $this->parameter('created', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    public function modified(DateTimeInterface|null $value = null): static
    {
        $this->parameter('modified', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    public function accessed(DateTimeInterface|null $value = null): static
    {
        $this->parameter('accessed', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    public function executable(bool|null $value = null): static
    {
        $this->parameter('executable', $value);
        return $this;
    }

    public function subscribed(bool|null $value = null): static
    {
        $this->parameter('isSubscribed', $value);
        return $this;
    }

    /**
     * Get or create a sharee, or clear all shares with null
     *
     * @param string|null $id Principal ID
     * @param NodePermissions|null $permissions Optional rights to bind
     * @return ($id is null ? static : NodePermissions)
     */
    public function sharees(string|null $id = null, ?NodePermissions $permissions = null): NodePermissions|static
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
        return new NodePermissions($this->_parameters->shareWith->$id);
    }
}
