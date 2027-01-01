<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use DateTimeInterface;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class ContactNoteParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Note');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function contents(string $value): static
    {
        $this->parameter('note', $value);
        return $this;
    }

    public function created(DateTimeInterface|null $value): static
    {
        $this->parameter('created', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    /**
     * Get or create the note author, or clear it
     *
     * @param bool $clear
     * @return ($clear is true ? static : ContactNoteAuthorParameters)
     */
    public function author(bool $clear = false): ContactNoteAuthorParameters|static
    {
        if ($clear) {
            return $this->parameter('author', null);
        }

        if (!isset($this->_parameters->author)) {
            $this->parameter('author', new \stdClass());
        }
        return new ContactNoteAuthorParameters($this->_parameters->author);
    }
}
