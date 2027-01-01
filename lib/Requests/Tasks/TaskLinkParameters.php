<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\RequestParameters;

/**
 * JSCalendar Link object of a task
 */
class TaskLinkParameters extends RequestParameters
{
    public function __construct(&$parameters = null)
    {
        parent::__construct($parameters);
        $this->parameter('@type', 'Link');
    }

    public function href(string|null $value = null): static
    {
        $this->parameter('href', $value);
        return $this;
    }

    /**
     * Point the link at an uploaded blob in place of an href
     */
    public function blob(string|null $value = null): static
    {
        $this->parameter('blobId', $value);
        return $this;
    }

    public function cid(string|null $value = null): static
    {
        $this->parameter('cid', $value);
        return $this;
    }

    public function contentType(string|null $value = null): static
    {
        $this->parameter('contentType', $value);
        return $this;
    }

    public function size(int|null $value = null): static
    {
        $this->parameter('size', $value);
        return $this;
    }

    /**
     * Set the link relation, such as "enclosure" for an attachment
     */
    public function rel(string|null $value = null): static
    {
        $this->parameter('rel', $value);
        return $this;
    }

    public function display(string|null $value = null): static
    {
        $this->parameter('display', $value);
        return $this;
    }

    public function label(string|null $value = null): static
    {
        $this->parameter('title', $value);
        return $this;
    }
}
