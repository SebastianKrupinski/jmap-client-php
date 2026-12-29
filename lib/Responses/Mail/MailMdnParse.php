<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Mail;

use JmapClient\Responses\Response;
use JmapClient\Responses\ResponseClasses;

/**
 * MDN/parse response, each blob holds one receipt
 */
class MailMdnParse extends Response
{
    public function __construct(array $response = [])
    {
        parent::__construct($response);

        $class = ResponseClasses::getParameter('MDN') ?? MailMdnParameters::class;
        foreach ($this->_response[self::RESPONSE_OBJECT]['parsed'] ?? [] as $blob => $entry) {
            $this->_response[self::RESPONSE_OBJECT]['parsed'][$blob] = new $class((array)$entry);
        }
    }

    /**
     * @return array<MailMdnParameters> receipts keyed by the blob id they were parsed from
     */
    public function objects(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['parsed'] ?? [];
    }

    /**
     * @return MailMdnParameters|null receipt parsed from the blob, null if it was not parsed
     */
    public function object(string $blob): MailMdnParameters|null
    {
        return $this->_response[self::RESPONSE_OBJECT]['parsed'][$blob] ?? null;
    }

    /**
     * @return list<string> blob ids that were not found
     */
    public function notFound(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['notFound'] ?? [];
    }

    /**
     * @return list<string> blob ids that could not be parsed as receipts
     */
    public function notParsable(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['notParsable'] ?? [];
    }
}
