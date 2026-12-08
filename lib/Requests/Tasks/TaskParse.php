<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\RequestParse;

/**
 * Task/parse, reads tasks from iCalendar blobs (urn:ietf:params:jmap:tasks:parse)
 */
class TaskParse extends RequestParse
{
    protected string $_space = 'urn:ietf:params:jmap:tasks:parse';
    protected string $_class = 'Task';
}
