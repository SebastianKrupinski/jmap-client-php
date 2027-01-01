<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use JmapClient\Enums\Mail\MailSignatureType;
use JmapClient\Requests\RequestParameters;

class MailIdentityParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
    }

    public function address(string $value): static
    {
        $this->parameter('email', $value);
        return $this;
    }

    public function name(string|null $value = null): static
    {
        $this->parameter('name', $value);
        return $this;
    }

    public function replyTo(string|null $address = null, string $name = ''): static
    {
        if ($address === null) {
            return $this->parameter('replyTo', null);
        }

        $this->parameterCollection('replyTo', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function bcc(string|null $address = null, string $name = ''): static
    {
        if ($address === null) {
            return $this->parameter('bcc', null);
        }

        $this->parameterCollection('bcc', (object) ['name' => $name, 'email' => $address]);
        return $this;
    }

    public function signature(string|null $value, MailSignatureType $type): static
    {
        return match ($type) {
            MailSignatureType::Plain => $this->signaturePlain($value),
            MailSignatureType::Html => $this->signatureHtml($value),
        };
    }

    public function signaturePlain(string|null $value = null): static
    {
        return $this->parameter('textSignature', $value);
    }

    public function signatureHtml(string|null $value = null): static
    {
        return $this->parameter('htmlSignature', $value);
    }
}
