<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Mail;

use JmapClient\Requests\Request;

/**
 * MDN/parse (RFC 9007 Section 2.2), reads read receipts from message blobs
 */
class MailMdnParse extends Request
{
    protected string $_space = 'urn:ietf:params:jmap:mdn';
    protected string $_class = 'MDN';
    protected string $_method = 'parse';

    /**
     * Sets the ids of the blobs to parse
     */
    public function target(string ...$id): static
    {
        $this->_command['blobIds'] = array_values($id);
        return $this;
    }
}
