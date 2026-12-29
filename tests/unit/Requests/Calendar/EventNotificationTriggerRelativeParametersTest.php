<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Calendar;

use DateInterval;
use InvalidArgumentException;
use JmapClient\Requests\Calendar\EventNotificationTriggerRelativeParameters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EventNotificationTriggerRelativeParametersTest extends TestCase
{
    public static function offsetProvider(): array
    {
        return [
            'zero' => ['PT0S', false, 'PT0S'],
            'seconds' => ['PT45S', false, 'PT45S'],
            'before' => ['PT15M', true, '-PT15M'],
            'days before' => ['P1DT2H', true, '-P1DT2H'],
        ];
    }

    #[DataProvider('offsetProvider')]
    public function testOffset(string $interval, bool $before, string $expected): void
    {
        $parameters = null;
        $trigger = new EventNotificationTriggerRelativeParameters($parameters);
        $trigger->bind($parameters);
        $offset = new DateInterval($interval);
        $offset->invert = $before ? 1 : 0;

        $trigger->offset($offset);

        $this->assertSame($expected, $parameters->offset);
    }

    public function testOffsetRejectsMonthsWithoutDayCount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new EventNotificationTriggerRelativeParameters())->offset(new DateInterval('P1M'));
    }
}
