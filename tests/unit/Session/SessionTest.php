<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Session;

use JmapClient\Session\Session;
use PHPUnit\Framework\TestCase;

class SessionTest extends TestCase
{
    public function testRawDataIsRetained(): void
    {
        $data = [
            'apiUrl' => 'https://jmap.example.com/api/',
            'username' => 'user@example.com',
            'state' => 'abc',
        ];

        $session = new Session($data);

        $this->assertSame($data, $session->getRawData());
    }

    public function testRawPropertyAccess(): void
    {
        $session = new Session(['apiUrl' => 'https://jmap.example.com/api/', 'x-vendor' => ['enabled' => true]]);

        $this->assertTrue($session->hasProperty('x-vendor'));
        $this->assertSame(['enabled' => true], $session->getProperty('x-vendor'));
        $this->assertFalse($session->hasProperty('missing'));
        $this->assertNull($session->getProperty('missing'));
        $this->assertSame('fallback', $session->getProperty('missing', 'fallback'));
    }
}
