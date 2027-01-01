<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use JmapClient\Enums\Contacts\ContactGrammaticalGender;
use JmapClient\Requests\RequestParameters;

class ContactSpeakToAsParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'SpeakToAs');
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    /**
     * Set the grammatical gender for addressing this contact
     * Standard values: animate, common, feminine, inanimate, masculine, neuter
     *
     * @param ContactGrammaticalGender|string|null $value
     * @return static
     */
    public function grammaticalGender(ContactGrammaticalGender|string|null $value = null): static
    {
        $this->parameter('grammaticalGender', $value instanceof ContactGrammaticalGender ? $value->value : $value);
        return $this;
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactPronounsParameters)
     */
    public function pronouns(string|null $id = null): ContactPronounsParameters|static
    {
        if ($id === null) {
            return $this->parameter('pronouns', null);
        }

        if (!isset($this->_parameters->pronouns?->$id)) {
            $this->parameterStructured('pronouns', $id, new \stdClass());
        }
        return new ContactPronounsParameters($this->_parameters->pronouns->$id);
    }
}
