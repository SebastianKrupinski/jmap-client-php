<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a requestTooLarge error: the number of ids in a
 * /get call, or of objects in a /set call, exceeds the server's maxObjectsInGet or maxObjectsInSet
 * limit (RFC 8620 sections 5.1 and 5.3)
 */
class RequestTooLargeException extends MethodException
{
}
