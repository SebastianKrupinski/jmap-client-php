<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The object given is invalid in some way
 */
class InvalidPropertiesException extends ObjectException
{
    /**
     * @return list<string> names of the invalid properties, empty when the server did not say
     */
    public function getProperties(): array
    {
        return $this->getError()['properties'] ?? [];
    }
}
