<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions\Object;

use JmapClient\Exceptions\ObjectException;

/**
 * The mailbox still has a child mailbox
 */
class MailboxHasChildException extends ObjectException
{
}
