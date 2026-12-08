<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use JmapClient\Responses\ResponsePermissions;

/**
 * TaskListRights (draft-ietf-jmap-tasks-07 Section 3)
 */
class TaskListPermissions extends ResponsePermissions
{
    public function read(): bool|null
    {
        return $this->parameter('mayReadItems');
    }

    public function write(): bool|null
    {
        return $this->parameter('mayWrite');
    }

    public function writePrivate(): bool|null
    {
        return $this->parameter('mayUpdatePrivate');
    }

    public function share(): bool|null
    {
        return $this->parameter('mayShare');
    }

    public function delete(): bool|null
    {
        return $this->parameter('mayDelete');
    }
}
