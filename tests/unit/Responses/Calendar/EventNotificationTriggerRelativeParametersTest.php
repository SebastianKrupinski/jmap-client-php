<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Calendar;

use JmapClient\Enums\Calendar\EventRelativeTo;
use JmapClient\Responses\Calendar\EventNotificationTriggerRelativeParameters;
use PHPUnit\Framework\TestCase;

class EventNotificationTriggerRelativeParametersTest extends TestCase
{
    public function testAnchor(): void
    {
        $trigger = new EventNotificationTriggerRelativeParameters(['relativeTo' => 'end', 'offset' => 'PT5M']);

        $this->assertSame(EventRelativeTo::End, $trigger->anchor());
    }

    public function testAnchorDefault(): void
    {
        $trigger = new EventNotificationTriggerRelativeParameters(['offset' => '-PT15M']);

        $this->assertSame(EventRelativeTo::Start, $trigger->anchor());
    }

    public function testOffsetSign(): void
    {
        $offset = static fn (string $value): string => (new EventNotificationTriggerRelativeParameters(['offset' => $value]))->offset()->format('%R%i');

        $this->assertSame('+5', $offset('PT5M'));
        $this->assertSame('+5', $offset('+PT5M'));
        $this->assertSame('-5', $offset('-PT5M'));
    }

    public function testOffsetMissing(): void
    {
        $this->assertNull((new EventNotificationTriggerRelativeParameters([]))->offset());
    }
}
