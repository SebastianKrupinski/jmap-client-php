<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Tasks;

use DateInterval;
use DateTimeImmutable;
use DateTimeZone;
use JmapClient\Enums\Calendar\EventRelativeTo;
use JmapClient\Enums\Tasks\TaskNotificationType;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Requests\RequestBundle;
use JmapClient\Requests\Tasks\TaskCopy;
use JmapClient\Requests\Tasks\TaskGet;
use JmapClient\Requests\Tasks\TaskListParameters;
use JmapClient\Requests\Tasks\TaskListPermissions;
use JmapClient\Requests\Tasks\TaskListSet;
use JmapClient\Requests\Tasks\TaskNotificationChanges;
use JmapClient\Requests\Tasks\TaskNotificationGet;
use JmapClient\Requests\Tasks\TaskNotificationQuery;
use JmapClient\Requests\Tasks\TaskNotificationQueryChanges;
use JmapClient\Requests\Tasks\TaskNotificationSet;
use JmapClient\Requests\Tasks\TaskParse;
use JmapClient\Requests\Tasks\TaskQuery;
use LogicException;
use PHPUnit\Framework\TestCase;

class TaskMethodRequestTest extends TestCase
{
    private function command(object $request): array
    {
        return json_decode(json_encode($request->jsonSerialize()[1]), true);
    }

    public function testTaskListProperties(): void
    {
        $request = new TaskListSet('a1');
        $list = $request->create('n1')->label('Errands')->priority(3);
        $list->sharees('p1')->read(true)->write(true)->writePrivate(true)->share(false)->delete(false);
        $list->sharees('p2', (new TaskListPermissions())->read(true));
        $list->defaultAlertsWithTime('d1')->trigger('offset')->anchor(EventRelativeTo::Start)->offset(new DateInterval('PT10M'));
        $list->defaultAlertsWithoutTime('d2')->trigger('offset')->offset(new DateInterval('PT9H'));

        $created = $this->command($request)['create']['n1'];

        $this->assertSame('Errands', $created['name']);
        $this->assertSame(3, $created['sortOrder']);
        $this->assertSame([
            'p1' => ['mayReadItems' => true, 'mayWrite' => true, 'mayUpdatePrivate' => true, 'mayShare' => false, 'mayDelete' => false],
            'p2' => ['mayReadItems' => true],
        ], $created['shareWith']);
        $this->assertSame(['@type' => 'OffsetTrigger', 'relativeTo' => 'start', 'offset' => 'PT10M'], $created['defaultAlertsWithTime']['d1']['trigger']);
        $this->assertSame('PT9H0M', $created['defaultAlertsWithoutTime']['d2']['trigger']['offset']);
    }

    public function testTaskListDefaultIsServerSet(): void
    {
        $this->assertFalse(method_exists(TaskListParameters::class, 'default'));
    }

    public function testTaskListSetDefaultOnSuccess(): void
    {
        $request = new TaskListSet('a1');
        $request->create('n1')->label('Work');
        $request->defaultOnSuccess('#n1');

        $this->assertSame('#n1', $this->command($request)['onSuccessSetIsDefault']);
    }

    public function testTaskGetRecurrenceOverrideLimits(): void
    {
        $request = new TaskGet('a1');
        $request->target('t1')
            ->recurrenceOverridesAfter(new DateTimeImmutable('2026-12-01 00:00:00', new DateTimeZone('Europe/Berlin')))
            ->recurrenceOverridesBefore(new DateTimeImmutable('2027-01-01T00:00:00Z'))
            ->timezone(new DateTimeZone('Europe/Berlin'));

        $command = $this->command($request);

        $this->assertSame('2026-11-30T23:00:00Z', $command['recurrenceOverridesAfter']);
        $this->assertSame('2027-01-01T00:00:00Z', $command['recurrenceOverridesBefore']);
        $this->assertSame('Europe/Berlin', $command['timeZone']);
    }

    public function testTaskQueryExpandsRecurrences(): void
    {
        $request = new TaskQuery('a1');
        $request->filter()
            ->after(new DateTimeImmutable('2026-12-01 00:00:00'))
            ->before(new DateTimeImmutable('2027-01-01 00:00:00'))
            ->progress(TaskProgress::NeedsAction, 'in-process');
        $request->expandRecurrences(true)->timezone(new DateTimeZone('Europe/Berlin'));

        $command = $this->command($request);

        $this->assertTrue($command['expandRecurrences']);
        $this->assertSame('Europe/Berlin', $command['timeZone']);
        $this->assertSame([
            'after' => '2026-12-01T00:00:00',
            'before' => '2027-01-01T00:00:00',
            'progress' => ['needs-action', 'in-process'],
        ], $command['filter']);
    }

    public function testTaskCopy(): void
    {
        $request = new TaskCopy('to', 'c1');
        $request->sourceAccount('from');
        $request->copy('k1', 't1')->in('list-9');

        $this->assertSame('Task/copy', $request->jsonSerialize()[0]);
        $this->assertEquals([
            'accountId' => 'to',
            'fromAccountId' => 'from',
            'create' => ['k1' => ['@type' => 'Task', 'taskListIds' => ['list-9' => true], 'id' => 't1']],
        ], $this->command($request));
    }

    public function testTaskParseUsesItsCapability(): void
    {
        $request = new TaskParse('a1');
        $request->target('b1', 'b2')->property('title', 'due');

        $bundle = new RequestBundle();
        $bundle->appendRequest($request);
        $encoded = json_decode($bundle->jsonEncode(), true);

        $this->assertSame('Task/parse', $request->jsonSerialize()[0]);
        $this->assertSame(['accountId' => 'a1', 'blobIds' => ['b1', 'b2'], 'properties' => ['title', 'due']], $this->command($request));
        $this->assertContains('urn:ietf:params:jmap:tasks:parse', $encoded['using']);
    }

    public function testTaskNotificationMethods(): void
    {
        $this->assertSame('TaskNotification/get', (new TaskNotificationGet('a1'))->jsonSerialize()[0]);
        $this->assertSame('TaskNotification/changes', (new TaskNotificationChanges('a1'))->jsonSerialize()[0]);
        $this->assertSame('TaskNotification/queryChanges', (new TaskNotificationQueryChanges('a1'))->jsonSerialize()[0]);

        $query = new TaskNotificationQuery('a1');
        $query->filter()
            ->after(new DateTimeImmutable('2026-12-01 00:00:00', new DateTimeZone('Europe/Berlin')))
            ->before(new DateTimeImmutable('2026-12-08T00:00:00Z'))
            ->type(TaskNotificationType::Updated)
            ->tasks('t1', 't2');
        $query->sort()->created(false);

        $command = $this->command($query);

        $this->assertSame([
            'after' => '2026-11-30T23:00:00Z',
            'before' => '2026-12-08T00:00:00Z',
            'type' => 'updated',
            'taskIds' => ['t1', 't2'],
        ], $command['filter']);
        $this->assertSame('created', $command['sort'][0]['property']);
        $this->assertFalse($command['sort'][0]['isAscending']);
    }

    public function testTaskNotificationSetOnlyDestroys(): void
    {
        $request = new TaskNotificationSet('a1');
        $request->delete('n1')->delete('n2');

        $this->assertSame(['accountId' => 'a1', 'destroy' => ['n1', 'n2']], $this->command($request));

        $this->expectException(LogicException::class);
        $request->create('k1');
    }
}
