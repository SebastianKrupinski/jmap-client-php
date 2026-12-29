<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses;

use JmapClient\Responses\ResponseGet;
use PHPUnit\Framework\TestCase;

class ResponseGetTest extends TestCase
{
    public function testNotFound(): void
    {
        $response = new ResponseGet(['Mailbox/get', ['list' => [['id' => 'm1']], 'notFound' => ['m2', 'm3']], 'get-1']);

        $this->assertCount(1, $response->objects());
        $this->assertSame(['m2', 'm3'], $response->notFound());
    }

    public function testNothingMissing(): void
    {
        $this->assertSame([], (new ResponseGet(['Mailbox/get', ['list' => [], 'notFound' => []], 'get-1']))->notFound());
        $this->assertSame([], (new ResponseGet(['Mailbox/get', ['list' => [], 'notFound' => null], 'get-1']))->notFound());
        $this->assertSame([], (new ResponseGet(['Mailbox/get', ['list' => []], 'get-1']))->notFound());
    }
}
