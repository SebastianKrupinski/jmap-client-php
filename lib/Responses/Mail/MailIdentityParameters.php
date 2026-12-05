<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Mail;

use JmapClient\Enums\Mail\MailSignatureType;
use JmapClient\Responses\ResponseParameters;

class MailIdentityParameters extends ResponseParameters
{
    public function id(): string|null
    {
        return $this->parameter('id');
    }

    public function name(): string|null
    {
        return $this->parameter('name');
    }

    public function address(): string|null
    {
        return $this->parameter('email');
    }

    public function reply(): array|null
    {
        return $this->parameter('replyTo');
    }

    public function bcc(): array|null
    {
        return $this->parameter('bcc');
    }

    /**
     * Without a type, the HTML signature if non-empty, else the text signature
     */
    public function signature(?MailSignatureType $type = null): string|null
    {
        if ($type !== null) {
            return match ($type) {
                MailSignatureType::Plain => $this->signatureText(),
                MailSignatureType::Html => $this->signatureHtml(),
            };
        }
        $html = $this->signatureHtml();
        if ($html !== null && $html !== '') {
            return $html;
        }
        $text = $this->signatureText();
        return $text !== '' ? $text : null;
    }

    public function signatureHtml(): string|null
    {
        return $this->parameter('htmlSignature');
    }

    public function signatureText(): string|null
    {
        return $this->parameter('textSignature');
    }

    public function deletable(): bool
    {
        return (bool) ($this->parameter('mayDelete') ?? false);
    }
}
