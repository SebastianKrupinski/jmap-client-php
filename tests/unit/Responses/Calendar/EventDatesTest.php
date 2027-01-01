<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Calendar;

use JmapClient\Responses\Calendar\EventParameters;
use JmapClient\Responses\Tasks\TaskParameters;
use PHPUnit\Framework\TestCase;

class EventDatesTest extends TestCase
{
    public function testOverrideInTimeZoneOfEvent(): void
    {
        $event = new EventParameters([
            'start' => '2026-06-01T09:00:00',
            'timeZone' => 'Europe/Berlin',
            'recurrenceOverrides' => [
                '2026-06-08T09:00:00' => ['start' => '2026-06-08T10:00:00', 'duration' => 'PT1H'],
                '2026-06-15T09:00:00' => ['start' => '2026-06-15T10:00:00', 'timeZone' => 'Europe/London'],
            ],
        ]);
        $overrides = $event->recurrenceMutations();

        $this->assertSame('2026-06-08T10:00:00+02:00', $overrides['2026-06-08T09:00:00']->starts($event->timezone())?->format(DATE_ATOM));
        $this->assertSame('2026-06-08T11:00:00+02:00', $overrides['2026-06-08T09:00:00']->ends($event->timezone())?->format(DATE_ATOM));
        $this->assertSame('2026-06-15T10:00:00+01:00', $overrides['2026-06-15T09:00:00']->starts($event->timezone())?->format(DATE_ATOM));
        $this->assertSame('2026-06-01T09:00:00+02:00', $event->starts('America/Toronto')?->format(DATE_ATOM));
    }

    public function testUntilInTimeZoneOfEvent(): void
    {
        $event = new EventParameters(['timeZone' => 'Europe/Berlin', 'recurrenceRule' => ['frequency' => 'weekly', 'until' => '2026-07-01T09:00:00']]);

        $this->assertSame('2026-07-01T09:00:00+02:00', $event->recurrenceRule()?->until($event->timezone())?->format(DATE_ATOM));
    }

    public function testFloatingTask(): void
    {
        $task = new TaskParameters(['start' => '2026-06-01T09:00:00', 'due' => '2026-06-02T09:00:00']);

        $this->assertSame('2026-06-01T09:00:00+00:00', $task->starts('UTC')?->format(DATE_ATOM));
        $this->assertSame('2026-06-02T09:00:00+00:00', $task->due('UTC')?->format(DATE_ATOM));
    }

    public function testDuration(): void
    {
        $duration = static fn (mixed $value) => (new EventParameters(['duration' => $value]))->duration();

        $this->assertSame(1, $duration('PT1H')?->h);
        $this->assertSame(1, $duration('+PT1H')?->h);
        $this->assertSame(1, $duration('-PT1H')?->invert);
        $this->assertNull($duration('bad'));
        $this->assertNull($duration(''));
        $this->assertNull($duration(null));
    }

    public function testAlertOffsetInvalid(): void
    {
        $event = new EventParameters(['alerts' => ['a1' => ['trigger' => ['@type' => 'OffsetTrigger', 'offset' => 'bad']]]]);

        $this->assertNull($event->notifications()['a1']->trigger()->offset());
    }
}
