<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Method;

use JmapClient\Exceptions\MethodException;

/**
 * Thrown when the server answers a method call with a accountNotSupportedByMethod error: the accountId
 * given corresponds to a valid account, but the account does not support this method or data type
 */
class AccountNotSupportedByMethodException extends MethodException
{
}
