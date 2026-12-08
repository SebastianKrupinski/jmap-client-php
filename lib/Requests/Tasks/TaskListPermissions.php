<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\RequestPermissions;

/**
 * TaskListRights of a sharee (draft-ietf-jmap-tasks-07 Section 3)
 */
class TaskListPermissions extends RequestPermissions
{
    public function read(bool $value): static
    {
        $this->parameter('mayReadItems', $value);
        return $this;
    }

    /**
     * Allow changing tasks, servers require writePrivate as well
     */
    public function write(bool $value): static
    {
        $this->parameter('mayWrite', $value);
        return $this;
    }

    public function writePrivate(bool $value): static
    {
        $this->parameter('mayUpdatePrivate', $value);
        return $this;
    }

    public function share(bool $value): static
    {
        $this->parameter('mayShare', $value);
        return $this;
    }

    public function delete(bool $value): static
    {
        $this->parameter('mayDelete', $value);
        return $this;
    }
}
