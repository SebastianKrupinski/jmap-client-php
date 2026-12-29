<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a fromAccountNotSupportedByMethod error: the
 * fromAccountId of a /copy call corresponds to an account that does not support this data type (RFC
 * 8620 section 5.4)
 */
class FromAccountNotSupportedByMethodException extends MethodException
{
}
