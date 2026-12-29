<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Calendar;

use JmapClient\Responses\Calendar\CalendarPermissions;
use PHPUnit\Framework\TestCase;

class CalendarPermissionsTest extends TestCase
{
    public function testRights(): void
    {
        $rights = new CalendarPermissions(['mayUpdatePrivate' => true, 'mayShare' => false]);

        $this->assertTrue($rights->writePrivate());
        $this->assertFalse($rights->manage());
    }
}
