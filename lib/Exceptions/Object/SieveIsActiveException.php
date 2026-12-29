<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The script is active and cannot be destroyed
 */
class SieveIsActiveException extends ObjectException
{
}
