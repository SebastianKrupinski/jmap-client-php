<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\RequestQueryChanges;

class TaskNotificationQueryChanges extends RequestQueryChanges
{
    protected string $_space = 'urn:ietf:params:jmap:tasks';
    protected string $_class = 'TaskNotification';
    protected string $_filterClass = TaskNotificationFilter::class;
    protected string $_sortClass = TaskNotificationSort::class;

    public function filter(): TaskNotificationFilter
    {
        return parent::filter();
    }

    public function sort(): TaskNotificationSort
    {
        return parent::sort();
    }
}
