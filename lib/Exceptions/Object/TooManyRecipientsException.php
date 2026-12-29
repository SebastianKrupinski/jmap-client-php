<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The envelope has more recipients than the server allows
 */
class TooManyRecipientsException extends ObjectException
{
    /**
     * Maximum number of recipients allowed, null when the server did not say
     */
    public function getMaxRecipients(): ?int
    {
        return $this->getError()['maxRecipients'] ?? null;
    }
}
