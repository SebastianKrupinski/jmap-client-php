<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Calendar;

use DateInterval;
use DateTimeImmutable;
use InvalidArgumentException;
use JmapClient\Requests\Calendar\EventParameters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EventParametersTest extends TestCase
{
    public static function durationProvider(): array
    {
        return [
            'zero' => ['PT0S', 'PT0S'],
            'seconds' => ['PT45S', 'PT45S'],
            'minutes and seconds' => ['PT1M30S', 'PT1M30S'],
            'days and hours' => ['P1DT2H', 'P1DT2H'],
            'weeks' => ['P1W', 'P7D'],
        ];
    }

    #[DataProvider('durationProvider')]
    public function testDuration(string $interval, string $expected): void
    {
        $parameters = null;
        $event = new EventParameters($parameters);
        $event->bind($parameters);

        $event->duration(new DateInterval($interval));

        $this->assertSame($expected, $parameters->duration);
    }

    public function testDurationFromDiffCountsMonthsAsDays(): void
    {
        $parameters = null;
        $event = new EventParameters($parameters);
        $event->bind($parameters);

        $event->duration((new DateTimeImmutable('2026-01-01'))->diff(new DateTimeImmutable('2026-02-02')));

        $this->assertSame('P32D', $parameters->duration);
    }

    public function testDurationRejectsMonthsWithoutDayCount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new EventParameters())->duration(new DateInterval('P1M'));
    }

    public function testOrganizerAndSender(): void
    {
        $parameters = null;
        $event = new EventParameters($parameters);
        $event->bind($parameters);

        $event->organizer('mailto:jane@example.com')->sender('jane@example.com');

        $this->assertSame('mailto:jane@example.com', $parameters->organizerCalendarAddress);
        $this->assertSame('jane@example.com', $parameters->sentBy);
    }
}
