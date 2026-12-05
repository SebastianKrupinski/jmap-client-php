<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses;

use JmapClient\Responses\ResponseBundle;
use JmapClient\Responses\ResponseGet;
use JmapClient\Responses\ResponseParse;
use PHPUnit\Framework\TestCase;

class ResponsePositionTest extends TestCase
{
    protected function setUp(): void
    {
        // fail on notices and warnings, phpunit only reports them
        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            throw new \ErrorException($message, 0, $severity, $file, $line);
        });
    }

    protected function tearDown(): void
    {
        restore_error_handler();
    }

    public function testBundleResponseByPosition(): void
    {
        $bundle = new ResponseBundle(['methodResponses' => [['Foo/bar', ['a' => 1], 'c0']]]);

        $this->assertSame(['Foo/bar', ['a' => 1], 'c0'], $bundle->response(0));
        $this->assertNull($bundle->response(1));
    }

    public function testGetObjectByPosition(): void
    {
        $response = new ResponseGet(['Foo/get', ['list' => [['id' => 'o1']]], 'c0']);

        $this->assertSame(['id' => 'o1'], $response->object(0));
        $this->assertNull($response->object(1));
    }

    public function testParseObjectByPosition(): void
    {
        $response = new ResponseParse(['Foo/parse', ['parsed' => [['id' => 'o1']]], 'c0']);

        $this->assertSame(['id' => 'o1'], $response->object(0));
        $this->assertNull($response->object(1));
    }
}
