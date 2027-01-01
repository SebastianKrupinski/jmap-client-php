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
use InvalidArgumentException;
use JmapClient\Enums\Calendar\EventAlertAction;
use JmapClient\Enums\Calendar\EventFrequency;
use JmapClient\Enums\Calendar\EventPrivacy;
use JmapClient\Enums\Calendar\EventRelativeTo;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Requests\Tasks\TaskMutationParameters;
use JmapClient\Requests\Tasks\TaskParameters;
use JmapClient\Requests\Tasks\TaskSet;
use PHPUnit\Framework\TestCase;

class TaskParametersTest extends TestCase
{
    private function encode(TaskParameters $task): array
    {
        $holder = null;
        $task->bind($holder);

        return json_decode(json_encode($holder), true);
    }

    public function testRawPathIsUnchanged(): void
    {
        $request = new TaskSet('a1');
        $request->create('k1')
            ->parametersRaw(['title' => 'Buy milk', 'progress' => 'needs-action'])
            ->type('Task')
            ->uid('u1')
            ->in('list-1');

        $this->assertSame(
            '{"title":"Buy milk","progress":"needs-action","@type":"Task","uid":"u1","taskListIds":{"list-1":true}}',
            json_encode($request->jsonSerialize()[1]['create']->k1)
        );
    }

    public function testTypedSettersMixWithRaw(): void
    {
        $request = new TaskSet('a1');
        $request->create('k1')->parametersRaw(['title' => 'Old'])->type('Task')->label('New')->due(new DateTimeImmutable('2026-12-24 17:00:00'));

        $task = $request->jsonSerialize()[1]['create']->k1;

        $this->assertSame('New', $task->title);
        $this->assertSame('2026-12-24T17:00:00', $task->due);
    }

    public function testWhatAndWhenProperties(): void
    {
        $zone = new DateTimeZone('Europe/Berlin');
        $task = (new TaskParameters())
            ->label('File taxes')
            ->descriptionContents('Gather receipts')
            ->descriptionType('text/plain')
            ->starts(new DateTimeImmutable('2026-12-01 09:00:00', $zone))
            ->due(new DateTimeImmutable('2026-12-31 17:30:00', $zone))
            ->estimatedDuration(new DateInterval('PT2H30M'))
            ->timezone('Europe/Berlin')
            ->timeless(false)
            ->locale('en')
            ->sequence(2)
            ->created(new DateTimeImmutable('2026-11-30 10:00:00', $zone))
            ->updated(new DateTimeImmutable('2026-11-30T09:00:00Z'));

        $this->assertSame([
            '@type' => 'Task',
            'title' => 'File taxes',
            'description' => 'Gather receipts',
            'descriptionContentType' => 'text/plain',
            'start' => '2026-12-01T09:00:00',
            'due' => '2026-12-31T17:30:00',
            'estimatedDuration' => 'PT2H30M',
            'timeZone' => 'Europe/Berlin',
            'showWithoutTime' => false,
            'locale' => 'en',
            'sequence' => 2,
            'created' => '2026-11-30T09:00:00Z',
            'updated' => '2026-11-30T09:00:00Z',
        ], $this->encode($task));
    }

    public function testProgressAndOrdering(): void
    {
        $task = (new TaskParameters())
            ->progress(TaskProgress::InProcess)
            ->percentComplete(40)
            ->progressUpdated(new DateTimeImmutable('2026-12-02T08:00:00+01:00'))
            ->priority(1)
            ->privacy(EventPrivacy::Private)
            ->order(5)
            ->useDefaultAlerts(true)
            ->color('red')
            ->tags('urgent', 'home')
            ->categories('http://example.com/finance');

        $encoded = $this->encode($task);

        $this->assertSame('in-process', $encoded['progress']);
        $this->assertSame(40, $encoded['percentComplete']);
        $this->assertSame('2026-12-02T07:00:00Z', $encoded['progressUpdated']);
        $this->assertSame(1, $encoded['priority']);
        $this->assertSame('private', $encoded['privacy']);
        $this->assertSame(5, $encoded['sortOrder']);
        $this->assertTrue($encoded['useDefaultAlerts']);
        $this->assertSame('red', $encoded['color']);
        $this->assertSame(['urgent' => true, 'home' => true], $encoded['keywords']);
        $this->assertSame(['http://example.com/finance' => true], $encoded['categories']);
    }

    public function testProgressTakesUnknownValues(): void
    {
        $this->assertSame('x-blocked', $this->encode((new TaskParameters())->progress('x-blocked'))['progress']);
    }

    public function testRelatedObjects(): void
    {
        $task = (new TaskParameters())->relation('parent-uid', 'parent')->relation('other-uid');

        $this->assertSame([
            'parent-uid' => ['@type' => 'Relation', 'relation' => ['parent' => true]],
            'other-uid' => ['@type' => 'Relation'],
        ], $this->encode($task)['relatedTo']);
    }

    public function testParticipantsLocationsLinksAlerts(): void
    {
        $task = new TaskParameters();
        $task->participants('p1')->name('Ann')->address('ann@example.com')->progress(TaskProgress::Completed)->percentComplete(100)->progressUpdated(new DateTimeImmutable('2026-12-03T10:00:00Z'));
        $task->physicalLocations('l1')->label('Office');
        $task->virtualLocations('v1')->label('Call')->location('https://meet.example.com/1');
        $task->links('a1')->blob('B123')->contentType('application/pdf')->size(2048)->rel('enclosure')->label('Receipt');
        $task->links('h1')->href('https://example.com/doc')->display('badge')->cid('c1');
        $task->notifications('n1')->action(EventAlertAction::Display)->trigger('offset')->anchor(EventRelativeTo::End)->offset(new DateInterval('PT15M'));

        $encoded = $this->encode($task);

        $this->assertSame([
            '@type' => 'Participant',
            'name' => 'Ann',
            'email' => 'ann@example.com',
            'progress' => 'completed',
            'percentComplete' => 100,
            'progressUpdated' => '2026-12-03T10:00:00Z',
        ], $encoded['participants']['p1']);
        $this->assertSame(['@type' => 'Location', 'name' => 'Office'], $encoded['locations']['l1']);
        $this->assertSame(['@type' => 'VirtualLocation', 'name' => 'Call', 'uri' => 'https://meet.example.com/1'], $encoded['virtualLocations']['v1']);
        $this->assertArrayNotHasKey('v1', $encoded['locations']);
        $this->assertSame(['@type' => 'Link', 'blobId' => 'B123', 'contentType' => 'application/pdf', 'size' => 2048, 'rel' => 'enclosure', 'title' => 'Receipt'], $encoded['links']['a1']);
        $this->assertSame(['@type' => 'Link', 'href' => 'https://example.com/doc', 'display' => 'badge', 'cid' => 'c1'], $encoded['links']['h1']);
        $this->assertSame([
            '@type' => 'Alert',
            'action' => 'display',
            'trigger' => ['@type' => 'OffsetTrigger', 'relativeTo' => 'end', 'offset' => 'PT15M'],
        ], $encoded['alerts']['n1']);
    }

    public function testRecurrence(): void
    {
        $task = (new TaskParameters())->starts(new DateTimeImmutable('2026-12-07 09:00:00'));
        $task->recurrenceRule(true)->frequency(EventFrequency::Weekly)->count(4);
        $task->recurrenceMutations(new DateTimeImmutable('2026-12-14 09:00:00'))->progress(TaskProgress::Completed);
        $task->recurrenceMutations(new DateTimeImmutable('2026-12-21 09:00:00'), (new TaskMutationParameters())->excluded(true));

        $encoded = $this->encode($task);

        $this->assertSame(['@type' => 'RecurrenceRule', 'frequency' => 'weekly', 'count' => 4], $encoded['recurrenceRule']);
        $this->assertSame([
            '2026-12-14T09:00:00' => ['progress' => 'completed'],
            '2026-12-21T09:00:00' => ['excluded' => true],
        ], $encoded['recurrenceOverrides']);
    }

    public function testEstimatedDurationFormats(): void
    {
        $format = fn (DateInterval $interval) => $this->encode((new TaskParameters())->estimatedDuration($interval))['estimatedDuration'];

        $this->assertSame('P1DT2H', $format(new DateInterval('P1DT2H')));
        $this->assertSame('PT45S', $format(new DateInterval('PT45S')));
        $this->assertSame('PT0S', $format(new DateInterval('PT0S')));
        $this->assertSame('P14D', $format(new DateInterval('P2W')));
        $this->assertSame('P31D', $format((new DateTimeImmutable('2026-01-01'))->diff(new DateTimeImmutable('2026-02-01'))));
    }

    public function testEstimatedDurationRejectsMonths(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TaskParameters())->estimatedDuration(new DateInterval('P1M'));
    }
}
