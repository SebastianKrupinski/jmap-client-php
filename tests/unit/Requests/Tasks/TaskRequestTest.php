<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Tasks;

use JmapClient\Requests\Tasks\TaskListSet;
use JmapClient\Requests\Tasks\TaskQuery;
use JmapClient\Requests\Tasks\TaskSet;
use PHPUnit\Framework\TestCase;

/** Task requests as draft-ietf-jmap-tasks-07 names them */
class TaskRequestTest extends TestCase
{
    public function testCreatedTaskIsTypedAndInItsLists(): void
    {
        $request = new TaskSet('a1');
        $request->create('k1')->uid('u1')->in('list-1')->in('list-2');

        $task = $request->jsonSerialize()[1]['create']->k1;

        $this->assertSame('Task', $task->{'@type'});
        $this->assertSame('u1', $task->uid);
        $this->assertEquals((object) ['list-1' => true, 'list-2' => true], $task->taskListIds);
        $this->assertObjectNotHasProperty('taskListId', $task);
    }

    public function testRawTaskTakesItsType(): void
    {
        $request = new TaskSet('a1');
        $request->create('k1')->parametersRaw(['title' => 'Buy milk'])->type('Task');

        $task = $request->jsonSerialize()[1]['create']->k1;

        $this->assertSame('Task', $task->{'@type'});
        $this->assertSame('Buy milk', $task->title);
    }

    public function testDestroyingAListWithItsTasks(): void
    {
        $request = new TaskListSet('a1');
        $request->delete('list-1');
        $request->deleteContents(true);

        $command = $request->jsonSerialize()[1];

        $this->assertTrue($command['onDestroyRemoveTasks']);
        $this->assertArrayNotHasKey('onDestroyRemoveEvents', $command);
    }

    public function testQueryFilterAndSort(): void
    {
        $request = new TaskQuery('a1');
        $request->filter()->in('list-1')->progress('completed')->text('milk')->title('Buy')->description('shop');
        $request->sort()->due(true)->order()->priority()->progress()->percentComplete();

        $command = $request->jsonSerialize()[1];

        $this->assertEquals((object) [
            'inTaskList' => 'list-1',
            'progress' => ['completed'],
            'text' => 'milk',
            'title' => 'Buy',
            'description' => 'shop',
        ], $command['filter']);
        $this->assertSame(['due', 'sortOrder', 'priority', 'progress', 'percentComplete'], array_map(static fn ($c) => ((object) $c)->property, $command['sort']));
        $this->assertTrue(((object) $command['sort'][0])->isAscending);
    }
}
