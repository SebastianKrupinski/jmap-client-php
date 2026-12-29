<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Request;

use JmapClient\Exceptions\RequestException;

/**
 * Thrown when the server rejects a request with a notRequest problem: the request parsed as JSON but
 * did not match the type signature of the Request object (RFC 8620 section 3.6.1)
 */
class NotRequestException extends RequestException
{
}
