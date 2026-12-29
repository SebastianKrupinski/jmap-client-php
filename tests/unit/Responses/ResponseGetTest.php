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

    public function testMissingList(): void
    {
        set_error_handler(static fn (int $severity, string $message): bool => throw new \ErrorException($message, 0, $severity));
        try {
            $this->assertSame([], (new ResponseGet(['Mailbox/get', [], 'get-1']))->objects());
            $this->assertSame([], (new ResponseGet(['Mailbox/get', ['list' => null], 'get-1']))->objects());
        } finally {
            restore_error_handler();
        }
    }
}
