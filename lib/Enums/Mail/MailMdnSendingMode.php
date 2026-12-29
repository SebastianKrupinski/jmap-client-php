<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Enums\Mail;

/**
 * Whether the user agreed to send a read receipt (RFC 9007 Section 2)
 */
enum MailMdnSendingMode: string
{
    case Manual = 'mdn-sent-manually';
    case Automatic = 'mdn-sent-automatically';
}
