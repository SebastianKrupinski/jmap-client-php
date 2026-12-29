<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a fromAccountNotFound error: the fromAccountId of
 * a /copy call does not correspond to a valid account (RFC 8620 section 5.4)
 */
class FromAccountNotFoundException extends MethodException
{
}
