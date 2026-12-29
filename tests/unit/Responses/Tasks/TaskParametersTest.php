<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Tasks;

use DateInterval;
use JmapClient\Enums\Calendar\EventAlertAction;
use JmapClient\Enums\Calendar\EventFrequency;
use JmapClient\Enums\Calendar\EventPrivacy;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Responses\Calendar\EventNotificationParameters;
use JmapClient\Responses\Calendar\EventPhysicalLocationParameters;
use JmapClient\Responses\Calendar\EventVirtualLocationParameters;
use JmapClient\Responses\Tasks\TaskGet;
use JmapClient\Responses\Tasks\TaskLinkParameters;
use JmapClient\Responses\Tasks\TaskListGet;
use JmapClient\Responses\Tasks\TaskListParameters;
use JmapClient\Responses\Tasks\TaskMutationParameters;
use JmapClient\Responses\Tasks\TaskParameters;
use JmapClient\Responses\Tasks\TaskParticipantParameters;
use PHPUnit\Framework\TestCase;

class TaskParametersTest extends TestCase
{
    public function testIn(): void
    {
        $parameters = new TaskParameters([
            'taskListIds' => ['list-1' => true, 'list-2' => true],
        ]);

        $this->assertSame(['list-1', 'list-2'], $parameters->in());
    }

    public function testInMissing(): void
    {
        $this->assertNull((new TaskParameters([]))->in());
    }

    public function testInNumericIds(): void
    {
        $parameters = new TaskParameters(json_decode('{"taskListIds":{"1":true}}', true));

        $this->assertSame(['1'], $parameters->in());
    }

    public function testTasksAreParameterObjects(): void
    {
        $response = new TaskGet(['Task/get', ['state' => 's1', 'list' => [['id' => 't1', 'taskListIds' => ['list-1' => true]]]], 'c0']);

        $task = $response->object(0);
        $this->assertInstanceOf(TaskParameters::class, $task);
        $this->assertSame('t1', $task->id());
        $this->assertSame(['list-1'], $task->in());
    }

    public function testTaskListsAreParameterObjects(): void
    {
        $response = new TaskListGet(['TaskList/get', ['state' => 's1', 'list' => [['id' => 'l1', 'name' => 'Errands']]], 'c0']);

        $list = $response->object(0);
        $this->assertInstanceOf(TaskListParameters::class, $list);
        $this->assertSame('Errands', $list->label());
    }

    public function testTypedProperties(): void
    {
        $task = new TaskParameters(json_decode(<<<'JSON'
            {
                "@type": "Task",
                "id": "t1",
                "uid": "u1",
                "taskListIds": {"list-1": true},
                "baseTaskId": null,
                "sortOrder": 7,
                "useDefaultAlerts": true,
                "title": "File taxes",
                "description": "Gather receipts",
                "start": "2026-12-01T09:00:00",
                "due": "2026-12-31T17:30:00",
                "estimatedDuration": "P1DT2H",
                "timeZone": "Europe/Berlin",
                "showWithoutTime": true,
                "percentComplete": 40,
                "progress": "in-process",
                "progressUpdated": "2026-12-02T07:00:00Z",
                "priority": 1,
                "privacy": "private",
                "color": "red",
                "locale": "en",
                "sequence": 3,
                "keywords": {"urgent": true, "2026": true},
                "categories": {"http://example.com/finance": true},
                "relatedTo": {"parent-uid": {"@type": "Relation", "relation": {"parent": true}}, "other-uid": {"@type": "Relation"}}
            }
            JSON, true));

        $this->assertSame('Task', $task->type());
        $this->assertNull($task->baseTaskId());
        $this->assertSame(7, $task->order());
        $this->assertTrue($task->useDefaultAlerts());
        $this->assertSame('File taxes', $task->label());
        $this->assertSame('Gather receipts', $task->descriptionContents());
        $this->assertSame('text/plain', $task->descriptionType());
        $this->assertSame('2026-12-01T09:00:00+01:00', $task->starts()->format(DATE_ATOM));
        $this->assertSame('2026-12-31T17:30:00+01:00', $task->due()->format(DATE_ATOM));
        $this->assertSame('Europe/Berlin', $task->due()->getTimezone()->getName());
        $this->assertSame('1 2', $task->estimatedDuration()->format('%d %h'));
        $this->assertSame('Europe/Berlin', $task->timezone());
        $this->assertTrue($task->timeless());
        $this->assertSame(40, $task->percentComplete());
        $this->assertSame(TaskProgress::InProcess, $task->progress());
        $this->assertSame('2026-12-02T07:00:00+00:00', $task->progressUpdated()->format(DATE_ATOM));
        $this->assertSame(1, $task->priority());
        $this->assertSame(EventPrivacy::Private, $task->privacy());
        $this->assertSame('red', $task->color());
        $this->assertSame('en', $task->locale());
        $this->assertSame(3, $task->sequence());
        $this->assertSame(['urgent', '2026'], $task->tags());
        $this->assertSame(['http://example.com/finance'], $task->categories());
        $this->assertSame(['parent-uid' => ['parent'], 'other-uid' => []], $task->relation());
    }

    public function testMissingProperties(): void
    {
        $task = new TaskParameters([]);

        $this->assertNull($task->label());
        $this->assertNull($task->starts());
        $this->assertNull($task->due());
        $this->assertNull($task->estimatedDuration());
        $this->assertNull($task->progress());
        $this->assertNull($task->percentComplete());
        $this->assertNull($task->priority());
        $this->assertNull($task->order());
        $this->assertNull($task->sequence());
        $this->assertNull($task->recurrenceRule());
        $this->assertNull($task->recurrenceId());
        $this->assertFalse($task->useDefaultAlerts());
        $this->assertFalse($task->timeless());
        $this->assertSame([], $task->tags());
        $this->assertSame([], $task->participants());
        $this->assertSame([], $task->links());
        $this->assertSame([], $task->notifications());
        $this->assertSame([], $task->recurrenceMutations());
    }

    public function testUnknownProgressIsAString(): void
    {
        $this->assertSame('x-blocked', (new TaskParameters(['progress' => 'x-blocked']))->progress());
    }

    public function testInvalidDurationIsNull(): void
    {
        $this->assertNull((new TaskParameters(['estimatedDuration' => 'soon']))->estimatedDuration());
        $this->assertSame(1, (new TaskParameters(['estimatedDuration' => '-PT1H']))->estimatedDuration()->invert);
    }

    public function testExpandedOccurrence(): void
    {
        $task = new TaskParameters([
            'id' => 'synthetic-1',
            'baseTaskId' => 't1',
            'recurrenceId' => '2026-12-14T09:00:00',
            'timeZone' => 'Europe/Berlin',
        ]);

        $this->assertSame('t1', $task->baseTaskId());
        $this->assertSame('2026-12-14T09:00:00+01:00', $task->recurrenceId()->format(DATE_ATOM));
    }

    public function testRecurrence(): void
    {
        $task = new TaskParameters([
            'recurrenceRule' => ['@type' => 'RecurrenceRule', 'frequency' => 'weekly', 'count' => 4],
            'recurrenceOverrides' => [
                '2026-12-14T09:00:00' => ['progress' => 'completed', 'title' => 'Late'],
                '2026-12-21T09:00:00' => ['excluded' => true],
            ],
        ]);

        $this->assertSame(EventFrequency::Weekly, $task->recurrenceRule()->frequency());
        $this->assertSame(4, $task->recurrenceRule()->count());

        $overrides = $task->recurrenceMutations();
        $this->assertSame(['2026-12-14T09:00:00', '2026-12-21T09:00:00'], array_keys($overrides));
        $this->assertContainsOnlyInstancesOf(TaskMutationParameters::class, $overrides);
        $this->assertSame(TaskProgress::Completed, $overrides['2026-12-14T09:00:00']->progress());
        $this->assertSame('Late', $overrides['2026-12-14T09:00:00']->label());
        $this->assertFalse($overrides['2026-12-14T09:00:00']->excluded());
        $this->assertTrue($overrides['2026-12-21T09:00:00']->excluded());
    }

    public function testSubObjects(): void
    {
        $task = new TaskParameters(json_decode(<<<'JSON'
            {
                "participants": {"1": {"@type": "Participant", "name": "Ann", "email": "ann@example.com", "progress": "completed", "percentComplete": 100, "progressUpdated": "2026-12-03T10:00:00Z"}},
                "locations": {"l1": {"@type": "Location", "name": "Office"}},
                "virtualLocations": {"v1": {"@type": "VirtualLocation", "name": "Call", "uri": "https://meet.example.com/1"}},
                "links": {"a1": {"@type": "Link", "blobId": "B123", "href": null, "contentType": "application/pdf", "size": 2048, "rel": "enclosure", "title": "Receipt", "display": "badge", "cid": "c1"}},
                "alerts": {"n1": {"@type": "Alert", "action": "display", "trigger": {"@type": "OffsetTrigger", "offset": "-PT15M"}}}
            }
            JSON, true));

        $participants = $task->participants();
        $this->assertCount(1, $participants);
        $this->assertArrayHasKey('1', $participants);
        $this->assertInstanceOf(TaskParticipantParameters::class, $participants['1']);
        $this->assertSame('Ann', $participants['1']->name());
        $this->assertSame('ann@example.com', $participants['1']->address());
        $this->assertSame(TaskProgress::Completed, $participants['1']->progress());
        $this->assertSame(100, $participants['1']->percentComplete());
        $this->assertSame('2026-12-03T10:00:00+00:00', $participants['1']->progressUpdated()->format(DATE_ATOM));

        $this->assertInstanceOf(EventPhysicalLocationParameters::class, $task->physicalLocations()['l1']);
        $this->assertSame('Office', $task->physicalLocations()['l1']->label());
        $this->assertInstanceOf(EventVirtualLocationParameters::class, $task->virtualLocations()['v1']);
        $this->assertSame('https://meet.example.com/1', $task->virtualLocations()['v1']->location());

        $link = $task->links()['a1'];
        $this->assertInstanceOf(TaskLinkParameters::class, $link);
        $this->assertSame('B123', $link->blob());
        $this->assertNull($link->href());
        $this->assertSame('application/pdf', $link->contentType());
        $this->assertSame(2048, $link->size());
        $this->assertSame('enclosure', $link->rel());
        $this->assertSame('Receipt', $link->label());
        $this->assertSame('badge', $link->display());
        $this->assertSame('c1', $link->cid());

        $alert = $task->notifications()['n1'];
        $this->assertInstanceOf(EventNotificationParameters::class, $alert);
        $this->assertSame(EventAlertAction::Display, $alert->action());
        $this->assertInstanceOf(DateInterval::class, $alert->trigger()->offset());
    }

    public function testPriority(): void
    {
        $this->assertNull((new TaskParameters([]))->priority());
        $this->assertSame(0, (new TaskParameters(['priority' => 0]))->priority());
        $this->assertSame(1, (new TaskParameters(['priority' => '1']))->priority());
    }
}
