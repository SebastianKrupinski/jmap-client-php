<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Calendar;

use DateTimeImmutable;
use JmapClient\Requests\Calendar\EventQuery;
use JmapClient\Requests\Calendar\EventSet;
use PHPUnit\Framework\TestCase;

class EventMethodRequestTest extends TestCase
{
    private function command(object $request): array
    {
        return json_decode(json_encode($request->jsonSerialize()[1]), true);
    }

    public function testSetSendsSchedulingMessages(): void
    {
        $request = new EventSet('a1');
        $this->assertArrayNotHasKey('sendSchedulingMessages', $this->command($request));

        $request->sendSchedulingMessages(true)->delete('e1');

        $command = $this->command($request);
        $this->assertTrue($command['sendSchedulingMessages']);
        $this->assertSame(['e1'], $command['destroy']);
    }

    public function testQueryExpandsRecurrences(): void
    {
        $request = new EventQuery('a1');
        $request->filter()
            ->after(new DateTimeImmutable('2026-12-01 00:00:00'))
            ->before(new DateTimeImmutable('2027-01-01 00:00:00'));
        $request->expandRecurrences(true);

        $command = $this->command($request);

        $this->assertTrue($command['expandRecurrences']);
        $this->assertSame(['after' => '2026-12-01T00:00:00', 'before' => '2027-01-01T00:00:00'], $command['filter']);
    }
}
