<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Enums\Mail;

/**
 * What happened to the message a read receipt is about (RFC 9007 Section 2)
 */
enum MailMdnType: string
{
    case Deleted = 'deleted';
    case Dispatched = 'dispatched';
    case Displayed = 'displayed';
    case Processed = 'processed';
}
