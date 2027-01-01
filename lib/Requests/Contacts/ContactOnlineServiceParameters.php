<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use JmapClient\Enums\Contacts\ContactContext;
use JmapClient\Requests\RequestParameters;

/**
 * An online service or messaging account of a contact (RFC 9553 2.3.2)
 */
class ContactOnlineServiceParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'OnlineService');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function service(string|null $value = null): static
    {
        $this->parameter('service', $value);
        return $this;
    }

    public function uri(string|null $value = null): static
    {
        $this->parameter('uri', $value);
        return $this;
    }

    public function user(string|null $value = null): static
    {
        $this->parameter('user', $value);
        return $this;
    }

    public function context(ContactContext|string ...$value): static
    {
        return $this->parameterSet('contexts', $value);
    }

    public function priority(int|null $value = null): static
    {
        $this->parameter('pref', $value);
        return $this;
    }

    public function label(string|null $value = null): static
    {
        $this->parameter('label', $value);
        return $this;
    }
}
