<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Contacts;

use JmapClient\Responses\Contacts\AddressBookPermissions;
use PHPUnit\Framework\TestCase;

class AddressBookPermissionsTest extends TestCase
{
    public function testRights(): void
    {
        $rights = new AddressBookPermissions(['mayShare' => true]);

        $this->assertTrue($rights->manage());
    }
}
