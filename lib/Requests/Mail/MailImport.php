<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use JmapClient\Exceptions\InvalidParameterTypeException;
use JmapClient\Requests\Request;
use JmapClient\Requests\RequestClasses;

/**
 * Email/import (RFC 8621 Section 4.8), only mailboxIds, keywords and receivedAt may be set on the import
 */
class MailImport extends Request
{
    protected string $_space = 'urn:ietf:params:jmap:mail';
    protected string $_class = 'Email';
    protected string $_method = 'import';
    protected string $_parametersClass = MailParameters::class;

    /**
     * Only import if the state of the account matches
     */
    public function state(string $state): static
    {
        $this->_command['ifInState'] = $state;
        return $this;
    }

    /**
     * Import an email, at least one mailbox must be set with in()
     *
     * @param string $id Creation identifier for the email
     * @param string $blob Identifier of the blob containing the raw message
     * @param MailParameters|null $object Optional email parameters object
     *
     * @return MailParameters The email parameters for method chaining
     */
    public function import(string $id, string $blob, mixed $object = null): MailParameters
    {
        // get the class to use (override or default)
        $class = RequestClasses::getParameter($this->_class . '.object') ?? $this->_parametersClass;

        // validate object type if provided
        if ($object !== null && !($object instanceof $class)) {
            throw new InvalidParameterTypeException($class, $object, 'object');
        }

        // keyed by id, so kept as an object to be encoded as a map whatever the ids
        $this->_command['emails'] ??= new \stdClass();
        if ($object !== null) {
            $object->bind($this->_command['emails']->{$id});
        } else {
            $this->_command['emails']->{$id} ??= new \stdClass();
        }
        $this->_command['emails']->{$id}->blobId = $blob;

        return new $class($this->_command['emails']->{$id});
    }
}
