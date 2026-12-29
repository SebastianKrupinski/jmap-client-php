<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a anchorNotFound error: an anchor argument was
 * supplied, but it cannot be found in the query results (RFC 8620 section 5.5)
 */
class AnchorNotFoundException extends MethodException
{
}
