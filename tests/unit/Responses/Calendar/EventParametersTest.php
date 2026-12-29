<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Calendar;

use JmapClient\Responses\Calendar\EventParameters;
use JmapClient\Responses\Calendar\EventPhysicalLocationParameters;
use PHPUnit\Framework\TestCase;

class EventParametersTest extends TestCase
{
    public function testIn(): void
    {
        $parameters = new EventParameters([
            'calendarIds' => ['calendar-1' => true, 'calendar-2' => true],
        ]);

        $this->assertSame(['calendar-1', 'calendar-2'], $parameters->in());
    }

    public function testInMissing(): void
    {
        $this->assertNull((new EventParameters([]))->in());
    }

    public function testInNumericIds(): void
    {
        $parameters = new EventParameters(json_decode('{"calendarIds":{"1":true,"b":true}}', true));

        $this->assertSame(['1', 'b'], $parameters->in());
    }

    public function testOrganizer(): void
    {
        $this->assertSame('mailto:jane@example.com', (new EventParameters(['organizerCalendarAddress' => 'mailto:jane@example.com']))->organizer());
        $this->assertNull((new EventParameters([]))->organizer());
    }

    public function testOccurrence(): void
    {
        $event = new EventParameters(['baseEventId' => 'e1', 'recurrenceId' => '2026-12-14T09:00:00', 'timeZone' => 'Europe/Berlin']);
        $this->assertSame('e1', $event->baseEventId());
        $this->assertSame('2026-12-14T09:00:00+01:00', $event->recurrenceId()->format('c'));

        $event = new EventParameters(['recurrenceId' => '2026-12-14T09:00:00', 'recurrenceIdTimeZone' => 'America/Toronto', 'timeZone' => 'Europe/Berlin']);
        $this->assertSame('2026-12-14T09:00:00-05:00', $event->recurrenceId()->format('c'));

        $this->assertNull((new EventParameters([]))->baseEventId());
        $this->assertNull((new EventParameters([]))->recurrenceId());
    }

    public function testMissingValues(): void
    {
        $this->assertSame([], (new EventParameters([]))->localizations());
        $this->assertNull((new EventParameters([]))->priority());
        $this->assertSame(0, (new EventParameters(['priority' => 0]))->priority());
        $this->assertSame(1, (new EventParameters(['priority' => '1']))->priority());
        $this->assertSame([], (new EventPhysicalLocationParameters([]))->attributes());
        $this->assertSame([], (new EventPhysicalLocationParameters([]))->links());
    }
}
