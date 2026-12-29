<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a unsupportedFilter error: the filter is
 * syntactically valid, but the server cannot process it (RFC 8620 section 5.5)
 */
class UnsupportedFilterException extends MethodException
{
}
