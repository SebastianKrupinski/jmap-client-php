<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit;

use JmapClient\ArrayObjectCollection;
use PHPUnit\Framework\TestCase;

class ArrayObjectCollectionTest extends TestCase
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

    public function testFirstReturnsFirstItem(): void
    {
        $collection = new ArrayObjectCollection(['a' => 'one', 'b' => 'two']);

        $this->assertSame('one', $collection->first());
    }

    public function testFirstOfEmptyCollectionIsNull(): void
    {
        $this->assertNull((new ArrayObjectCollection())->first());
    }

    public function testIteratesKeysAndValues(): void
    {
        $collection = new ArrayObjectCollection(['a' => 'one', 'b' => 'two']);

        $seen = [];
        foreach ($collection as $key => $value) {
            $seen[$key] = $value;
        }

        $this->assertSame(['a' => 'one', 'b' => 'two'], $seen);
    }

    public function testLastReturnsLastItem(): void
    {
        $collection = new ArrayObjectCollection(['a' => 'one', 'b' => 'two']);

        $this->assertSame('two', $collection->last());
    }
}
