<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

/**
 * Override of one occurrence of a recurring task (recurrenceOverrides)
 */
class TaskMutationParameters extends TaskCommonParameters
{
    public function excluded(): bool
    {
        return $this->parameter('excluded') === true;
    }
}
