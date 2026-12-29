<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Mail;

use JmapClient\Enums\Mail\MailMdnActionMode;
use JmapClient\Enums\Mail\MailMdnSendingMode;
use JmapClient\Enums\Mail\MailMdnType;
use JmapClient\Responses\ResponseParameters;

class MailMdnParameters extends ResponseParameters
{
    /**
     * Returns the id of the message the receipt is for, null if the server could not match it
     */
    public function message(): string|null
    {
        return $this->parameter('forEmailId');
    }

    public function subject(): string|null
    {
        return $this->parameter('subject');
    }

    public function bodyText(): string|null
    {
        return $this->parameter('textBody');
    }

    public function includeOriginal(): bool
    {
        return $this->parameter('includeOriginalMessage') ?? false;
    }

    public function reportingAgent(): string|null
    {
        return $this->parameter('reportingUA');
    }

    /**
     * Returns what happened to the message
     */
    public function type(): MailMdnType|null
    {
        return MailMdnType::tryFrom($this->disposition('type'));
    }

    public function actionMode(): MailMdnActionMode|null
    {
        return MailMdnActionMode::tryFrom($this->disposition('actionMode'));
    }

    public function sendingMode(): MailMdnSendingMode|null
    {
        return MailMdnSendingMode::tryFrom($this->disposition('sendingMode'));
    }

    public function gateway(): string|null
    {
        return $this->parameter('mdnGateway');
    }

    /**
     * Returns the recipient the message was first sent to, with the address type
     */
    public function originalRecipient(): string|null
    {
        return $this->parameter('originalRecipient');
    }

    /**
     * Returns the recipient the receipt was sent for, with the address type
     */
    public function finalRecipient(): string|null
    {
        return $this->parameter('finalRecipient');
    }

    /**
     * Returns the Message-ID header of the message the receipt is for
     */
    public function originalMessageId(): string|null
    {
        return $this->parameter('originalMessageId');
    }

    /**
     * @return list<string>
     */
    public function errors(): array
    {
        return $this->parameter('error') ?? [];
    }

    /**
     * @return array<string,string> extension fields by name
     */
    public function extensions(): array
    {
        return $this->parameter('extensionFields') ?? [];
    }

    private function disposition(string $name): string
    {
        $value = $this->parameter('disposition')[$name] ?? null;
        return is_string($value) ? strtolower($value) : '';
    }
}
