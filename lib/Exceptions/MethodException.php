<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions;

use JmapClient\Responses\ResponseException;

/**
 * Method level error the server answers a method call with (RFC 8620 section 3.6.2)
 */
class MethodException extends ResponseException
{
    public function getResponse(): ResponseException
    {
        return $this;
    }

    /**
     * Error type, one of the ResponseException constants
     */
    public function getType(): string
    {
        return $this->type();
    }
}
