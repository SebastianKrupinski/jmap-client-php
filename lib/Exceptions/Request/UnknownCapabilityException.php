<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Request;

use JmapClient\Exceptions\RequestException;

/**
 * Thrown when the server rejects a request with an unknownCapability problem: the request included a
 * capability in its "using" property that the server does not support (RFC 8620 section 3.6.1)
 */
class UnknownCapabilityException extends RequestException
{
}
