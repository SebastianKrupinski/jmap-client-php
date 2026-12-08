<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Enums\Tasks;

/**
 * Progress of a task (draft-ietf-jmap-tasks-07 Section 4.8.2), servers may use other values
 */
enum TaskProgress: string
{
    case NeedsAction = 'needs-action';
    case InProcess = 'in-process';
    case Completed = 'completed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
}
