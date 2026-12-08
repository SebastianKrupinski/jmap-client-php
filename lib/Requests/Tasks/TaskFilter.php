<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use DateTimeInterface;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestFilter;

class TaskFilter extends RequestFilter
{
    public function in(string $value): static
    {
        $this->condition('inTaskList', $value);

        return $this;
    }

    public function uid(string $value): static
    {
        $this->condition('uid', $value);

        return $this;
    }

    /**
     * Tasks due, or starting when they have no due, at or after this wall clock time in the query time zone
     */
    public function after(DateTimeInterface $value): static
    {
        $this->condition('after', RequestDate::local($value));

        return $this;
    }

    /**
     * Tasks starting, or due when they have no start, before this wall clock time in the query time zone
     */
    public function before(DateTimeInterface $value): static
    {
        $this->condition('before', RequestDate::local($value));

        return $this;
    }

    /**
     * Tasks whose progress is one of the given ones
     */
    public function progress(TaskProgress|string ...$value): static
    {
        $this->condition('progress', array_map(static fn ($entry) => $entry instanceof TaskProgress ? $entry->value : $entry, $value));

        return $this;
    }

    public function text(string $value): static
    {
        $this->condition('text', $value);

        return $this;
    }

    public function title(string $value): static
    {
        $this->condition('title', $value);

        return $this;
    }

    public function description(string $value): static
    {
        $this->condition('description', $value);

        return $this;
    }
}
