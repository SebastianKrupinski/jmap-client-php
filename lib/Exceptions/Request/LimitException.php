<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Request;

use JmapClient\Exceptions\RequestException;

/**
 * Thrown when the server rejects a request with a limit problem: processing it would have exceeded one
 * of the request limits of the core capability, e.g. maxCallsInRequest (RFC 8620 section 3.6.1)
 */
class LimitException extends RequestException
{
    /**
     * Name of the limit the request would have exceeded, e.g. maxSizeRequest, null when the server did not say
     */
    public function getLimit(): ?string
    {
        $limit = $this->getProblem()['limit'] ?? null;
        return is_string($limit) ? $limit : null;
    }
}
