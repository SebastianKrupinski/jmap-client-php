<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Mail;

use JmapClient\Exceptions\ExceptionFactory;
use JmapClient\Exceptions\ObjectException;
use JmapClient\Responses\Response;
use JmapClient\Responses\ResponseClasses;

/**
 * MDN/send response, followed by an Email/set response for the messages that were updated
 */
class MailMdnSend extends Response
{
    public function __construct(array $response = [])
    {
        parent::__construct($response);

        $class = ResponseClasses::getParameter('MDN') ?? MailMdnParameters::class;
        foreach ($this->_response[self::RESPONSE_OBJECT]['sent'] ?? [] as $id => $entry) {
            $this->_response[self::RESPONSE_OBJECT]['sent'][$id] = new $class((array)$entry);
        }
    }

    /**
     * @return array<MailMdnParameters> receipts keyed by creation id, holding only the properties set by the server
     */
    public function sendSuccesses(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['sent'] ?? [];
    }

    public function sendSuccess(string $id): MailMdnParameters|null
    {
        return $this->_response[self::RESPONSE_OBJECT]['sent'][$id] ?? null;
    }

    public function failures(): bool
    {
        return $this->sendFailures() !== [];
    }

    /**
     * @return array<ObjectException> errors keyed by creation id, not thrown
     */
    public function sendFailures(): array
    {
        return array_map(ExceptionFactory::fromObjectError(...), $this->_response[self::RESPONSE_OBJECT]['notSent'] ?? []);
    }

    public function sendFailure(string $id): ObjectException|null
    {
        $error = $this->_response[self::RESPONSE_OBJECT]['notSent'][$id] ?? null;
        return $error !== null ? ExceptionFactory::fromObjectError($error) : null;
    }
}
