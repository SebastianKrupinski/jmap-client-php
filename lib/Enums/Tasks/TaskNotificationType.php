<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Enums\Tasks;

/**
 * Change a task notification records (draft-ietf-jmap-tasks-07 Section 6)
 */
enum TaskNotificationType: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Destroyed = 'destroyed';
}
