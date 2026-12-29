<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The server forbids duplicates and the object already exists
 */
class AlreadyExistsException extends ObjectException
{
    /**
     * Id of the existing object, null when the server did not say
     */
    public function getExistingId(): ?string
    {
        return $this->getError()['existingId'] ?? null;
    }
}
