<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The envelope has a recipient that is not a valid address
 */
class InvalidRecipientsException extends ObjectException
{
    /**
     * @return list<string> addresses that are not valid, empty when the server did not say
     */
    public function getInvalidRecipients(): array
    {
        return $this->getError()['invalidRecipients'] ?? [];
    }
}
