<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Tasks;

use JmapClient\Enums\Tasks\TaskNotificationType;
use JmapClient\Responses\ResponseClasses;
use JmapClient\Responses\Tasks\TaskCopy;
use JmapClient\Responses\Tasks\TaskNotificationGet;
use JmapClient\Responses\Tasks\TaskNotificationParameters;
use JmapClient\Responses\Tasks\TaskParameters;
use JmapClient\Responses\Tasks\TaskParse;
use PHPUnit\Framework\TestCase;

class TaskMethodResponseTest extends TestCase
{
    public function testMethodsAreRegistered(): void
    {
        foreach (['Task/copy', 'Task/parse', 'TaskNotification/get', 'TaskNotification/set', 'TaskNotification/changes', 'TaskNotification/query', 'TaskNotification/queryChanges'] as $command) {
            $this->assertTrue(class_exists(ResponseClasses::getCommand($command)), $command);
        }
        $this->assertSame(TaskNotificationParameters::class, ResponseClasses::getParameter('TaskNotification'));
    }

    public function testTaskCopy(): void
    {
        $response = new TaskCopy(['Task/copy', [
            'fromAccountId' => 'from',
            'accountId' => 'to',
            'oldState' => 's1',
            'newState' => 's2',
            'created' => ['k1' => ['id' => 't9']],
            'notCreated' => ['k2' => ['type' => 'forbidden']],
        ], 'c0']);

        $this->assertSame('from', $response->sourceAccount());
        $this->assertSame(['id' => 't9'], $response->createSuccess('k1'));
        $this->assertSame('forbidden', $response->createFailure('k2')->getType());
    }

    public function testTaskParse(): void
    {
        $response = new TaskParse(['Task/parse', [
            'accountId' => 'a1',
            'parsed' => ['b1' => [['@type' => 'Task', 'title' => 'One'], ['@type' => 'Task', 'title' => 'Two']]],
            'notFound' => ['b2'],
            'notParsable' => ['b3'],
        ], 'c0']);

        $tasks = $response->object('b1');
        $this->assertCount(2, $tasks);
        $this->assertContainsOnlyInstancesOf(TaskParameters::class, $tasks);
        $this->assertSame('Two', $tasks[1]->label());
        $this->assertSame(['b1'], array_keys($response->objects()));
        $this->assertNull($response->object('b2'));
        $this->assertSame(['b2'], $response->notFound());
        $this->assertSame(['b3'], $response->notParsable());
    }

    public function testTaskParseWithNothingParsed(): void
    {
        $response = new TaskParse(['Task/parse', ['accountId' => 'a1', 'parsed' => null, 'notFound' => null, 'notParsable' => ['b1']], 'c0']);

        $this->assertSame([], $response->objects());
        $this->assertSame([], $response->notFound());
        $this->assertSame(['b1'], $response->notParsable());
    }

    public function testTaskNotifications(): void
    {
        $response = new TaskNotificationGet(['TaskNotification/get', ['state' => 's1', 'list' => [[
            'id' => 'n1',
            'created' => '2026-12-05T10:00:00Z',
            'changedBy' => ['name' => 'Ann', 'email' => null, 'principalId' => 'p1'],
            'type' => 'updated',
            'taskId' => 't1',
            'task' => ['@type' => 'Task', 'title' => 'Before'],
            'taskPatch' => ['title' => 'After'],
        ]]], 'c0']);

        $notification = $response->object(0);
        $this->assertInstanceOf(TaskNotificationParameters::class, $notification);
        $this->assertSame('n1', $notification->id());
        $this->assertSame('2026-12-05T10:00:00+00:00', $notification->created()->format(DATE_ATOM));
        $this->assertSame(['name' => 'Ann', 'email' => null, 'principalId' => 'p1'], $notification->changedBy());
        $this->assertSame(TaskNotificationType::Updated, $notification->type());
        $this->assertSame('t1', $notification->taskId());
        $this->assertSame('Before', $notification->task()->label());
        $this->assertSame(['title' => 'After'], $notification->taskPatch());
    }

    public function testTaskNotificationWithoutOptionalParts(): void
    {
        $notification = new TaskNotificationParameters(['type' => 'x-moved']);

        $this->assertSame('x-moved', $notification->type());
        $this->assertNull($notification->changedBy());
        $this->assertNull($notification->task());
        $this->assertNull($notification->taskPatch());
    }
}
