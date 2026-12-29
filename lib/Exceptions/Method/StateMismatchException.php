<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a stateMismatch error: an ifInState argument was
 * supplied and it does not match the current state (RFC 8620 sections 5.3 and 5.4)
 */
class StateMismatchException extends MethodException
{
}
