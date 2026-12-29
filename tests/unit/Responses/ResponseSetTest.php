<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses;

use JmapClient\Exceptions\Object\AlreadyExistsException;
use JmapClient\Exceptions\Object\InvalidPatchException;
use JmapClient\Exceptions\Object\MailboxHasEmailException;
use JmapClient\Responses\ResponseSet;
use PHPUnit\Framework\TestCase;

class ResponseSetTest extends TestCase
{
    public function testFailuresAreTypedExceptions(): void
    {
        $response = new ResponseSet(['Mailbox/set', [
            'notCreated' => ['c1' => ['type' => 'alreadyExists', 'existingId' => 'm0']],
            'notUpdated' => ['u1' => ['type' => 'invalidPatch', 'description' => null]],
            'notDestroyed' => ['d1' => ['type' => 'mailboxHasEmail']],
        ], 'set-1']);

        $this->assertInstanceOf(AlreadyExistsException::class, $response->createFailure('c1'));
        $this->assertInstanceOf(InvalidPatchException::class, $response->updateFailure('u1'));
        $this->assertInstanceOf(MailboxHasEmailException::class, $response->deleteFailure('d1'));
        $this->assertSame(['type' => 'mailboxHasEmail'], $response->deleteFailure('d1')->getError());
        $this->assertInstanceOf(AlreadyExistsException::class, $response->createFailures()['c1']);
        $this->assertInstanceOf(InvalidPatchException::class, $response->updateFailures()['u1']);
        $this->assertInstanceOf(MailboxHasEmailException::class, $response->deleteFailures()['d1']);
    }

    public function testNoFailures(): void
    {
        $response = new ResponseSet(['Mailbox/set', ['created' => ['c1' => ['id' => 'm1']], 'notUpdated' => null], 'set-1']);

        $this->assertNull($response->createFailure('c1'));
        $this->assertNull($response->updateFailure('u1'));
        $this->assertNull($response->deleteFailure('d1'));
        $this->assertSame([], $response->createFailures());
        $this->assertSame([], $response->updateFailures());
        $this->assertSame([], $response->deleteFailures());
    }

    public function testEmptyFailureListsAreNotFailures(): void
    {
        $this->assertFalse((new ResponseSet(['Mailbox/set', ['notCreated' => [], 'notUpdated' => [], 'notDestroyed' => []], 'set-1']))->failures());
        $this->assertFalse((new ResponseSet(['Mailbox/set', ['notCreated' => null], 'set-1']))->failures());
        $this->assertTrue((new ResponseSet(['Mailbox/set', ['notCreated' => [], 'notDestroyed' => ['d1' => ['type' => 'notFound']]], 'set-1']))->failures());
    }
}
