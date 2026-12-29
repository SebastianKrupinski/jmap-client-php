<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Calendar;

use JmapClient\Enums\Calendar\EventParticipantRole;
use JmapClient\Responses\Calendar\EventParticipantParameters;
use PHPUnit\Framework\TestCase;

class EventParticipantParametersTest extends TestCase
{
    public function testCalendarAddress(): void
    {
        $participant = new EventParticipantParameters(['calendarAddress' => 'mailto:bob@example.com']);

        $this->assertSame('mailto:bob@example.com', $participant->calendarAddress());
    }

    public function testCalendarAddressMissing(): void
    {
        $this->assertNull((new EventParticipantParameters([]))->calendarAddress());
    }

    public function testRole(): void
    {
        $this->assertSame(EventParticipantRole::Required, (new EventParticipantParameters(['role' => 'required']))->role());
        $this->assertSame('x-scribe', (new EventParticipantParameters(['role' => 'x-scribe']))->role());
        $this->assertNull((new EventParticipantParameters([]))->role());
    }

    public function testOwner(): void
    {
        $this->assertTrue((new EventParticipantParameters(['isOwner' => true]))->owner());
        $this->assertTrue((new EventParticipantParameters(['roles' => ['owner' => true]]))->owner());
        $this->assertFalse((new EventParticipantParameters(['isOwner' => false, 'roles' => ['owner' => true]]))->owner());
        $this->assertFalse((new EventParticipantParameters([]))->owner());
    }
}
