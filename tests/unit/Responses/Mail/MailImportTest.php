<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Mail;

use JmapClient\Responses\Mail\MailImport;
use JmapClient\Responses\ResponseClasses;
use PHPUnit\Framework\TestCase;

class MailImportTest extends TestCase
{
    public function testImportResponse(): void
    {
        $class = ResponseClasses::getCommand('Email/import');
        $this->assertSame(MailImport::class, $class);

        $created = ['id' => 'e1', 'blobId' => 'blob-1', 'threadId' => 't1', 'size' => 1024];
        $response = new $class(['Email/import', [
            'accountId' => 'account-1',
            'oldState' => 's1',
            'newState' => 's2',
            'created' => ['k1' => $created],
            'notCreated' => ['k2' => ['type' => 'alreadyExists', 'existingId' => 'e0']],
        ], 'import-1']);

        $this->assertSame('account-1', $response->account());
        $this->assertSame('s1', $response->stateOld());
        $this->assertSame('s2', $response->stateNew());
        $this->assertSame($created, $response->createSuccess('k1'));
        $this->assertNull($response->createSuccess('k2'));
        $this->assertTrue($response->failures());
        $this->assertSame('e0', $response->createFailure('k2')->getExistingId());
    }
}
