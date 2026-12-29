<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Calendar;

use JmapClient\Requests\Calendar\EventQuery;
use PHPUnit\Framework\TestCase;

class EventFilterTest extends TestCase
{
    public function testAttendeeSendsParticipantCondition(): void
    {
        $request = new EventQuery('a1');
        $request->filter()->attendee('jane@example.com');

        $command = json_decode(json_encode($request->jsonSerialize()[1]), true);

        $this->assertSame(['participant' => 'jane@example.com'], $command['filter']);
    }
}
