<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a tooManyChanges error: the number of changes
 * exceeds the maxChanges argument of a /queryChanges call (RFC 8620 section 5.6)
 */
class TooManyChangesException extends MethodException
{
}
