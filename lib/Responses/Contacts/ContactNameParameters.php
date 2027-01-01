<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Contacts;

use JmapClient\Enums\Contacts\ContactPhoneticSystem;
use JmapClient\Responses\ResponseParameters;

class ContactNameParameters extends ResponseParameters
{
    public function type(): string|null
    {
        return $this->parameter('@type');
    }

    public function full(): string|null
    {
        return $this->parameter('full');
    }

    public function components(): array
    {
        $collection = $this->parameter('components') ?? [];
        foreach ($collection as $key => $data) {
            $collection[$key] = new ContactNameComponentParameters($data);
        }

        return $collection;
    }

    public function separator(): string|null
    {
        return $this->parameter('defaultSeparator');
    }

    public function ordered(): bool|null
    {
        return $this->parameter('isOrdered');
    }

    public function sorting(): array|null
    {
        return $this->parameter('sortAs');
    }

    public function phoneticScript(): string|null
    {
        return $this->parameter('phoneticScript');
    }

    public function phoneticSystem(): ContactPhoneticSystem|string|null
    {
        $value = $this->parameter('phoneticSystem');
        return is_string($value) ? (ContactPhoneticSystem::tryFrom($value) ?? $value) : null;
    }
}
