<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use JmapClient\Enums\Contacts\ContactResourceKind;

class ContactCryptoParameters extends ContactResourceParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'CryptoKey');
    }

    public function kind(ContactResourceKind|string|null $value = null): static
    {
        return $value === null ? $this->parameter('kind', null) : parent::kind($value);
    }
}
