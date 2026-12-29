<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Request;

use JmapClient\Exceptions\RequestException;

/**
 * Thrown when the server rejects a request with a notJSON problem: the content type of the request was
 * not application/json or the request did not parse as I-JSON (RFC 8620 section 3.6.1)
 */
class NotJsonException extends RequestException
{
}
