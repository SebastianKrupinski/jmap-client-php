<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Contacts;

use JmapClient\Enums\Contacts\ContactContext;
use JmapClient\Responses\ResponseParameters;

class ContactAliasParameters extends ResponseParameters
{
    public function type(): string|null
    {
        return $this->parameter('@type');
    }

    public function name(): string|null
    {
        return $this->parameter('name');
    }

    public function context(): array|null
    {
        $collection = $this->parameter('contexts') ?? [];
        return array_map(fn ($value) => ContactContext::tryFrom((string) $value) ?? (string) $value, array_keys($collection));
    }

    public function priority(): int|null
    {
        $value = $this->parameter('pref');
        return $value !== null ? (int)$value : null;
    }
}
