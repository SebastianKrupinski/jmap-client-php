<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use JmapClient\Responses\ResponseParameters;

/**
 * JSCalendar Link object of a task
 */
class TaskLinkParameters extends ResponseParameters
{
    public function href(): string|null
    {
        return $this->parameter('href');
    }

    public function blob(): string|null
    {
        return $this->parameter('blobId');
    }

    public function cid(): string|null
    {
        return $this->parameter('cid');
    }

    public function contentType(): string|null
    {
        return $this->parameter('contentType');
    }

    public function size(): int|null
    {
        $value = $this->parameter('size');
        return is_int($value) ? $value : null;
    }

    public function rel(): string|null
    {
        return $this->parameter('rel');
    }

    public function display(): string|null
    {
        return $this->parameter('display');
    }

    public function label(): string|null
    {
        return $this->parameter('title');
    }
}
