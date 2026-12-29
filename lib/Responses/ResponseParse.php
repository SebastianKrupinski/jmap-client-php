<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses;

class ResponseParse extends Response
{
    public function __construct(array $response = [])
    {
        parent::__construct($response);

        // retrieve class for this response object type
        $class = ResponseClasses::getParameter($this->class());
        // evaluate if class was found
        if ($class !== null) {
            // convert response objects to classes
            foreach ($this->_response[self::RESPONSE_OBJECT]['parsed'] ?? [] as $key => $entry) {
                $this->_response[self::RESPONSE_OBJECT]['parsed'][$key] = new $class($entry);
            }
        }
    }

    public function state(): string
    {
        return (isset($this->_response[self::RESPONSE_OBJECT]['state'])) ? $this->_response[self::RESPONSE_OBJECT]['state'] : '';
    }

    /**
     * @return array<mixed> objects keyed by the blob id they were parsed from
     */
    public function objects(): array
    {
        return (isset($this->_response[self::RESPONSE_OBJECT]['parsed'])) ? $this->_response[self::RESPONSE_OBJECT]['parsed'] : [];
    }

    /**
     * Returns the object parsed from the blob, null if it was not parsed
     */
    public function object(string $blob): mixed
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
     * @return list<string> blob ids that could not be parsed
     */
    public function notParsable(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['notParsable'] ?? [];
    }
}
