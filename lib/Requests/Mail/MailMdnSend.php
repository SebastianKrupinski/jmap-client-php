<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use JmapClient\Enums\Mail\MailKeyword;
use JmapClient\Exceptions\InvalidParameterTypeException;
use JmapClient\Requests\Request;
use JmapClient\Requests\RequestClasses;

/**
 * MDN/send (RFC 9007 Section 2.1), sends read receipts for received messages
 */
class MailMdnSend extends Request
{
    protected string $_space = 'urn:ietf:params:jmap:mdn';
    protected array $_spaceRequired = ['urn:ietf:params:jmap:mail'];
    protected string $_class = 'MDN';
    protected string $_method = 'send';
    protected string $_parametersClass = MailMdnParameters::class;

    /**
     * Sets the identity the receipts are sent from
     */
    public function identity(string $id): static
    {
        $this->_command['identityId'] = $id;
        return $this;
    }

    /**
     * Send a receipt, a disposition must be set, the message is marked with $mdnsent on success
     *
     * @param string $id Creation identifier for the receipt
     * @param string $message Identifier of the received message
     * @param MailMdnParameters|null $object Optional receipt parameters object
     *
     * @return MailMdnParameters The receipt parameters for method chaining
     */
    public function send(string $id, string $message, mixed $object = null): MailMdnParameters
    {
        // get the class to use (override or default)
        $class = RequestClasses::getParameter($this->_class . '.object') ?? $this->_parametersClass;

        // validate object type if provided
        if ($object !== null && !($object instanceof $class)) {
            throw new InvalidParameterTypeException($class, $object, 'object');
        }

        // keyed by id, so kept as an object to be encoded as a map whatever the ids
        $this->_command['send'] ??= new \stdClass();
        if ($object !== null) {
            $object->bind($this->_command['send']->{$id});
        } else {
            $this->_command['send']->{$id} ??= new \stdClass();
        }
        $this->_command['send']->{$id}->forEmailId = $message;

        if (!isset($this->_command['onSuccessUpdateEmail']->{'#' . $id})) {
            $this->completionUpdate($id, []);
        }

        return new $class($this->_command['send']->{$id});
    }

    /**
     * Define further changes to the message once the receipt is sent, $mdnsent is always set
     *
     * @param string $id Creation identifier of the receipt
     * @param array<string,mixed> $patch Patch to apply to the message
     */
    public function completionUpdate(string $id, array $patch): static
    {
        $keyword = MailKeyword::MdnSent->value;
        if (isset($patch['keywords'])) {
            $patch['keywords'] = (object)([$keyword => true] + (array)$patch['keywords']);
        } else {
            $patch = ['keywords/' . $keyword => true] + $patch;
        }

        $this->_command['onSuccessUpdateEmail'] ??= new \stdClass();
        $this->_command['onSuccessUpdateEmail']->{'#' . $id} = (object)$patch;

        return $this;
    }
}
