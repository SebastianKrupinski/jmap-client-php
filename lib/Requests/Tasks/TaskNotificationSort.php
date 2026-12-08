<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\RequestSort;

class TaskNotificationSort extends RequestSort
{
    public function created(bool $value = false): static
    {
        $this->condition('created', $value);

        return $this;
    }
}
