<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The object would exceed the maximum size the server allows
 */
class TooLargeException extends ObjectException
{
    /**
     * Maximum size allowed in octets, null when the server did not say
     */
    public function getMaxSize(): ?int
    {
        return $this->getError()['maxSize'] ?? null;
    }
}
