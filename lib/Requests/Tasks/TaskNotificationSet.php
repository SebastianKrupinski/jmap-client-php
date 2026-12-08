<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Tasks;

use JmapClient\Requests\Interfaces\RequestParametersInterface;
use JmapClient\Requests\RequestSet;
use LogicException;

/**
 * TaskNotification/set, which only destroys notifications
 */
class TaskNotificationSet extends RequestSet
{
    protected string $_space = 'urn:ietf:params:jmap:tasks';
    protected string $_class = 'TaskNotification';

    /**
     * Notifications are created by the server only
     *
     * @throws LogicException always
     */
    public function create(string $id, mixed $object = null): RequestParametersInterface
    {
        throw new LogicException('Task notifications can only be destroyed');
    }

    /**
     * Delete a task notification
     *
     * @param string $id Task notification identifier
     *
     * @return self
     */
    public function delete(string $id): static
    {
        return parent::delete($id);
    }
}
