<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests;

use JmapClient\Requests\Mail\MailSet;
use PHPUnit\Framework\TestCase;

class RequestSetTest extends TestCase
{
    public function testPatchAfterUpdateOfSameIdIsRejected(): void
    {
        $request = new MailSet('a1');
        $request->update('m1');

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('must be accessed via update() method');
        $request->patch('m1');
    }

    public function testUpdateAfterPatchOfSameIdIsRejected(): void
    {
        $request = new MailSet('a1');
        $request->patch('m1');

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('must be accessed via patch() method');
        $request->update('m1');
    }

    public function testUpdateAndPatchOfDifferentIdsAreAllowed(): void
    {
        $request = new MailSet('a1');
        $request->update('m1')->subject('updated');
        $request->patch('m2')->path('keywords/$seen', true);

        $command = $request->jsonSerialize()[1];

        $this->assertSame('updated', $command['update']->m1->subject);
        $this->assertTrue($command['update']->m2->{'keywords/$seen'});
    }
}
