<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a serverPartialFail error: some, but not all,
 * expected changes described by the method occurred
 */
class ServerPartialFailException extends MethodException
{
}
