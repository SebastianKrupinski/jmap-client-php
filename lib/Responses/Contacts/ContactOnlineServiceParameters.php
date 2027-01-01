<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Contacts;

use JmapClient\Enums\Contacts\ContactContext;
use JmapClient\Responses\ResponseParameters;

/**
 * An online service or messaging account of a contact (RFC 9553 2.3.2)
 */
class ContactOnlineServiceParameters extends ResponseParameters
{
    public function type(): string|null
    {
        return $this->parameter('@type');
    }

    public function service(): string|null
    {
        return $this->parameter('service');
    }

    public function uri(): string|null
    {
        return $this->parameter('uri');
    }

    public function user(): string|null
    {
        return $this->parameter('user');
    }

    public function context(): array
    {
        return array_map(fn ($value) => ContactContext::tryFrom((string) $value) ?? (string) $value, array_keys($this->parameter('contexts') ?? []));
    }

    public function priority(): int|null
    {
        $value = $this->parameter('pref');
        return $value !== null ? (int)$value : null;
    }

    public function label(): string|null
    {
        return $this->parameter('label');
    }
}
