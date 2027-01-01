<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use JmapClient\Enums\Mail\MailMdnActionMode;
use JmapClient\Enums\Mail\MailMdnSendingMode;
use JmapClient\Enums\Mail\MailMdnType;
use JmapClient\Requests\RequestParameters;

class MailMdnParameters extends RequestParameters
{
    /**
     * Sets the id of the received message the receipt is for
     */
    public function message(string $value): static
    {
        return $this->parameter('forEmailId', $value);
    }

    /**
     * Sets what happened to the message, and whether the user did it and agreed to send the receipt
     */
    public function disposition(
        MailMdnType|string $type,
        MailMdnActionMode|string $action = MailMdnActionMode::Manual,
        MailMdnSendingMode|string $sending = MailMdnSendingMode::Manual
    ): static {
        return $this->parameter('disposition', (object)[
            'actionMode' => $action instanceof MailMdnActionMode ? $action->value : $action,
            'sendingMode' => $sending instanceof MailMdnSendingMode ? $sending->value : $sending,
            'type' => $type instanceof MailMdnType ? $type->value : $type,
        ]);
    }

    public function subject(string|null $value = null): static
    {
        return $this->parameter('subject', $value);
    }

    /**
     * Sets the human readable part of the receipt, as plain text
     */
    public function bodyText(string|null $value = null): static
    {
        return $this->parameter('textBody', $value);
    }

    /**
     * Attaches the original message to the receipt
     */
    public function includeOriginal(bool $value = true): static
    {
        return $this->parameter('includeOriginalMessage', $value);
    }

    /**
     * Sets the name of the client creating the receipt
     */
    public function reportingAgent(string|null $value = null): static
    {
        return $this->parameter('reportingUA', $value);
    }

    /**
     * Sets the recipient the receipt is sent for, with the address type, like "rfc822; user@example.com"
     */
    public function finalRecipient(string|null $value = null): static
    {
        return $this->parameter('finalRecipient', $value);
    }

    /**
     * Adds an extension field to the receipt
     */
    public function extension(string $name, string $value): static
    {
        return $this->parameterStructured('extensionFields', $name, $value);
    }
}
