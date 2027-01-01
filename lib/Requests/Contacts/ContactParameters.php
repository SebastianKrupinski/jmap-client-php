<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Contacts;

use DateTimeInterface;
use JmapClient\Enums\Contacts\ContactKind;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class ContactParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Card');
        $this->parameter('version', '1.0');
    }

    /** Metadata Properties */

    public function in(string $value): static
    {
        $this->parameterStructured('addressBookIds', $value, true);
        return $this;
    }

    public function uid(string $value): static
    {
        $this->parameter('uid', $value);
        return $this;
    }

    public function type(string $value): static
    {
        $this->parameter('@type', $value);
        return $this;
    }

    public function version(string $value): static
    {
        $this->parameter('version', $value);
        return $this;
    }

    public function created(DateTimeInterface|null $value): static
    {
        $this->parameter('created', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    public function updated(DateTimeInterface|null $value): static
    {
        $this->parameter('updated', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    public function source(string|null $value): static
    {
        $this->parameter('prodId', $value);
        return $this;
    }

    public function kind(ContactKind|string|null $value): static
    {
        $this->parameter('kind', $value instanceof ContactKind ? $value->value : $value);
        return $this;
    }

    public function language(string|null $value): static
    {
        $this->parameter('language', $value);
        return $this;
    }

    public function members(string ...$values): static
    {
        foreach ($values as $value) {
            $this->parameterStructured('members', $value, true);
        }
        return $this;
    }

    /**
     * Get or create a relation, or clear all relations with null
     *
     * @param string|null $uid Related contact UID
     * @return ($uid is null ? static : ContactRelationParameters)
     */
    public function relations(string|null $uid): ContactRelationParameters|static
    {
        if ($uid === null) {
            return $this->parameter('relatedTo', null);
        }

        if (!isset($this->_parameters->relatedTo?->$uid)) {
            $this->parameterStructured('relatedTo', $uid, new \stdClass());
        }
        return new ContactRelationParameters($this->_parameters->relatedTo->$uid);
    }

    /** Name Properties */

    /**
     * Get or create the contact name, or clear it
     *
     * @param bool $clear
     * @return ($clear is true ? static : ContactNameParameters)
     */
    public function name(bool $clear = false): ContactNameParameters|static
    {
        if ($clear) {
            return $this->parameter('name', null);
        }

        if (!isset($this->_parameters->name)) {
            $this->parameter('name', new \stdClass());
        }
        return new ContactNameParameters($this->_parameters->name);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactAliasParameters)
     */
    public function aliases(string|null $id): ContactAliasParameters|static
    {
        if ($id === null) {
            return $this->parameter('nicknames', null);
        }

        if (!isset($this->_parameters->nicknames?->$id)) {
            $this->parameterStructured('nicknames', $id, new \stdClass());
        }
        return new ContactAliasParameters($this->_parameters->nicknames->$id);
    }

    /**
     * Get or create the form of address, or clear it
     *
     * @param bool $clear
     * @return ($clear is true ? static : ContactSpeakToAsParameters)
     */
    public function speakToAs(bool $clear = false): ContactSpeakToAsParameters|static
    {
        if ($clear) {
            return $this->parameter('speakToAs', null);
        }

        if (!isset($this->_parameters->speakToAs)) {
            $this->parameter('speakToAs', new \stdClass());
        }
        return new ContactSpeakToAsParameters($this->_parameters->speakToAs);
    }

    /** Personal Properties */

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactAnniversaryParameters)
     */
    public function anniversaries(string|null $id): ContactAnniversaryParameters|static
    {
        if ($id === null) {
            return $this->parameter('anniversaries', null);
        }

        if (!isset($this->_parameters->anniversaries?->$id)) {
            $this->parameterStructured('anniversaries', $id, new \stdClass());
        }
        return new ContactAnniversaryParameters($this->_parameters->anniversaries->$id);
    }

    /** Organization Properties */

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactTitleParameters)
     */
    public function titles(string|null $id): ContactTitleParameters|static
    {
        if ($id === null) {
            return $this->parameter('titles', null);
        }

        if (!isset($this->_parameters->titles?->$id)) {
            $this->parameterStructured('titles', $id, new \stdClass());
        }
        return new ContactTitleParameters($this->_parameters->titles->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactOrganizationParameters)
     */
    public function organizations(string|null $id): ContactOrganizationParameters|static
    {
        if ($id === null) {
            return $this->parameter('organizations', null);
        }

        if (!isset($this->_parameters->organizations?->$id)) {
            $this->parameterStructured('organizations', $id, new \stdClass());
        }
        return new ContactOrganizationParameters($this->_parameters->organizations->$id);
    }

    /** Communication Properties  */

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactEmailParameters)
     */
    public function emails(string|null $id): ContactEmailParameters|static
    {
        if ($id === null) {
            return $this->parameter('emails', null);
        }

        if (!isset($this->_parameters->emails?->$id)) {
            $this->parameterStructured('emails', $id, new \stdClass());
        }
        return new ContactEmailParameters($this->_parameters->emails->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactPhoneParameters)
     */
    public function phones(string|null $id): ContactPhoneParameters|static
    {
        if ($id === null) {
            return $this->parameter('phones', null);
        }

        if (!isset($this->_parameters->phones?->$id)) {
            $this->parameterStructured('phones', $id, new \stdClass());
        }
        return new ContactPhoneParameters($this->_parameters->phones->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactAddressParameters)
     */
    public function addresses(string|null $id): ContactAddressParameters|static
    {
        if ($id === null) {
            return $this->parameter('addresses', null);
        }

        if (!isset($this->_parameters->addresses?->$id)) {
            $this->parameterStructured('addresses', $id, new \stdClass());
        }
        return new ContactAddressParameters($this->_parameters->addresses->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactOnlineServiceParameters)
     */
    public function onlineServices(string|null $id): ContactOnlineServiceParameters|static
    {
        if ($id === null) {
            return $this->parameter('onlineServices', null);
        }

        if (!isset($this->_parameters->onlineServices?->$id)) {
            $this->parameterStructured('onlineServices', $id, new \stdClass());
        }
        return new ContactOnlineServiceParameters($this->_parameters->onlineServices->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactLanguageParameters)
     */
    public function preferredLanguages(string|null $id): ContactLanguageParameters|static
    {
        if ($id === null) {
            return $this->parameter('preferredLanguages', null);
        }

        if (!isset($this->_parameters->preferredLanguages?->$id)) {
            $this->parameterStructured('preferredLanguages', $id, new \stdClass());
        }
        return new ContactLanguageParameters($this->_parameters->preferredLanguages->$id);
    }

    /** Commentary Properties */

    public function tags(string ...$value): static
    {
        $collection = [];
        foreach ($value as $entry) {
            $collection[$entry] = true;
        }
        $this->parameter('keywords', (object)$collection);
        return $this;
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactNoteParameters)
     */
    public function notes(string|null $id): ContactNoteParameters|static
    {
        if ($id === null) {
            return $this->parameter('notes', null);
        }

        if (!isset($this->_parameters->notes?->$id)) {
            $this->parameterStructured('notes', $id, new \stdClass());
        }
        return new ContactNoteParameters($this->_parameters->notes->$id);
    }

    /** Resources Properties  */

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactCryptoParameters)
     */
    public function crypto(string|null $id): ContactCryptoParameters|static
    {
        if ($id === null) {
            return $this->parameter('cryptoKeys', null);
        }

        if (!isset($this->_parameters->cryptoKeys?->$id)) {
            $this->parameterStructured('cryptoKeys', $id, new \stdClass());
        }
        return new ContactCryptoParameters($this->_parameters->cryptoKeys->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactDirectoryParameters)
     */
    public function directories(string|null $id): ContactDirectoryParameters|static
    {
        if ($id === null) {
            return $this->parameter('directories', null);
        }

        if (!isset($this->_parameters->directories?->$id)) {
            $this->parameterStructured('directories', $id, new \stdClass());
        }
        return new ContactDirectoryParameters($this->_parameters->directories->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactLinkParameters)
     */
    public function links(string|null $id): ContactLinkParameters|static
    {
        if ($id === null) {
            return $this->parameter('links', null);
        }

        if (!isset($this->_parameters->links?->$id)) {
            $this->parameterStructured('links', $id, new \stdClass());
        }
        return new ContactLinkParameters($this->_parameters->links->$id);
    }

    /**
     * Get or create an entry, or clear the collection with null
     *
     * @param string|null $id Entry identifier
     * @return ($id is null ? static : ContactMediaParameters)
     */
    public function media(string|null $id): ContactMediaParameters|static
    {
        if ($id === null) {
            return $this->parameter('media', null);
        }

        if (!isset($this->_parameters->media?->$id)) {
            $this->parameterStructured('media', $id, new \stdClass());
        }
        return new ContactMediaParameters($this->_parameters->media->$id);
    }
}
