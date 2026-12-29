<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server can not calculate the changes since the state given to a /changes or
 * /queryChanges call (RFC 8620 sections 5.2 and 5.6), as it no longer holds the history back to it
 *
 * The client must invalidate what it holds and fetch everything again, then follow the changes
 * from the state that gives it.
 */
class CannotCalculateChangesException extends MethodException
{
}
