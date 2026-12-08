<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\RequestCopy;

/**
 * Task/copy
 *
 * @extends RequestCopy<TaskParameters>
 */
class TaskCopy extends RequestCopy
{
    protected string $_space = 'urn:ietf:params:jmap:tasks';
    protected string $_class = 'Task';
    protected string $_parametersClass = TaskParameters::class;

    public function copy(string $id, string $source, mixed $object = null): TaskParameters
    {
        return parent::copy($id, $source, $object);
    }
}
