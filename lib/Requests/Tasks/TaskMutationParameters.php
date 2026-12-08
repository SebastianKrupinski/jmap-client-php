<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

/**
 * Override of one occurrence of a recurring task (recurrenceOverrides)
 */
class TaskMutationParameters extends TaskCommonParameters
{
    /**
     * Remove the occurrence from the recurrence
     */
    public function excluded(bool $value): static
    {
        $this->parameter('excluded', $value);
        return $this;
    }
}
