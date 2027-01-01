<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use DateTimeInterface;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class MailVacationParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
    }

    /**
     * Set whether vacation response is enabled
     *
     * @param bool $value Should vacation response be sent
     *
     * @return static
     */
    public function enabled(bool $value): static
    {
        return $this->parameter('isEnabled', $value);
    }

    /**
     * Set the start date for vacation response
     *
     * @param DateTimeInterface|null $value Start time or null for immediate effect
     *
     * @return static
     */
    public function start(DateTimeInterface|null $value = null): static
    {
        return $this->parameter('fromDate', $value === null ? null : RequestDate::utc($value));
    }

    /**
     * Set the end date for vacation response
     *
     * @param DateTimeInterface|null $value End time or null for no end date
     *
     * @return static
     */
    public function end(DateTimeInterface|null $value = null): static
    {
        return $this->parameter('toDate', $value === null ? null : RequestDate::utc($value));
    }

    /**
     * Set the subject line for vacation response
     *
     * @param string|null $value Subject text (null for server-generated)
     *
     * @return static
     */
    public function subject(string|null $value = null): static
    {
        return $this->parameter('subject', $value);
    }

    /**
     * Set the plaintext body for vacation response
     *
     * @param string|null $value Plaintext body content
     *
     * @return static
     */
    public function textBody(string|null $value = null): static
    {
        return $this->parameter('textBody', $value);
    }

    /**
     * Set the HTML body for vacation response
     *
     * @param string|null $value HTML body content
     *
     * @return static
     */
    public function htmlBody(string|null $value = null): static
    {
        return $this->parameter('htmlBody', $value);
    }
}
