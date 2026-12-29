<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * A blob the object refers to does not exist
 */
class BlobNotFoundException extends ObjectException
{
    /**
     * @return list<string> ids of the blobs that were not found, empty when the server did not say
     */
    public function getNotFound(): array
    {
        return $this->getError()['notFound'] ?? [];
    }
}
