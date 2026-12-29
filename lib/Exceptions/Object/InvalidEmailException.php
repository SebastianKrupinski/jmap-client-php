<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The message to send is invalid in some way
 */
class InvalidEmailException extends ObjectException
{
    /**
     * @return list<string> names of the invalid message properties, empty when the server did not say
     */
    public function getProperties(): array
    {
        return $this->getError()['properties'] ?? [];
    }
}
