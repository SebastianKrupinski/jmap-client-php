<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Sieve;

use JmapClient\Exceptions\ExceptionFactory;
use JmapClient\Exceptions\ObjectException;
use JmapClient\Responses\Response;

/**
 * SieveScript/validate response, error is null when the script is valid
 */
class ScriptValidate extends Response
{
    public function valid(): bool
    {
        return $this->error() === null;
    }

    /**
     * Returns why the script is invalid as a typed exception without throwing it, null if it is valid
     */
    public function error(): ObjectException|null
    {
        $error = $this->_response[self::RESPONSE_OBJECT]['error'] ?? null;
        return $error !== null ? ExceptionFactory::fromObjectError($error) : null;
    }

    /**
     * Error type, for example invalidSieve or blobNotFound
     */
    public function errorType(): string|null
    {
        return $this->error()?->getError()['type'] ?? null;
    }

    public function errorDescription(): string|null
    {
        return $this->error()?->getError()['description'] ?? null;
    }
}
