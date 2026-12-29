<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Enums\Mail;

/**
 * Whether the action that led to a read receipt was performed by the user (RFC 9007 Section 2)
 */
enum MailMdnActionMode: string
{
    case Manual = 'manual-action';
    case Automatic = 'automatic-action';
}
