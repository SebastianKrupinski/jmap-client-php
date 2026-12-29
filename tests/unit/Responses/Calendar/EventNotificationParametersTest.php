<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Calendar;

use JmapClient\Responses\Calendar\EventNotificationParameters;
use JmapClient\Responses\Calendar\EventNotificationTriggerAbsoluteParameters;
use JmapClient\Responses\Calendar\EventNotificationTriggerRelativeParameters;
use JmapClient\Responses\Calendar\EventNotificationTriggerUnknownParameters;
use PHPUnit\Framework\TestCase;

class EventNotificationParametersTest extends TestCase
{
    public function testTriggerByType(): void
    {
        $trigger = static fn (array $value): mixed => (new EventNotificationParameters(['trigger' => $value]))->trigger();

        $this->assertInstanceOf(EventNotificationTriggerAbsoluteParameters::class, $trigger(['@type' => 'AbsoluteTrigger']));
        $this->assertInstanceOf(EventNotificationTriggerRelativeParameters::class, $trigger(['@type' => 'OffsetTrigger']));
        $this->assertInstanceOf(EventNotificationTriggerUnknownParameters::class, $trigger(['offset' => 'PT5M']));
        $unknown = $trigger(['@type' => 'x-trigger', 'x-value' => 1]);
        $this->assertInstanceOf(EventNotificationTriggerUnknownParameters::class, $unknown);
        $this->assertSame(1, $unknown->parameter('x-value'));
    }

    public function testTriggerMissing(): void
    {
        $this->assertNull((new EventNotificationParameters([]))->trigger());
    }
}
