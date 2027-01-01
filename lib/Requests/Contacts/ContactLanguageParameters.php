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
 * A language a contact prefers to be contacted in (RFC 9553 2.3.4)
 */
class ContactLanguageParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'LanguagePref');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function language(string $value): static
    {
        $this->parameter('language', $value);
        return $this;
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

    public function priority(int|null $value): static
    {
        $this->parameter('pref', $value);
        return $this;
    }
}
