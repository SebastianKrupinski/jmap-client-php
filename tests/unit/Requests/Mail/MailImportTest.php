<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Mail;

use DateTimeImmutable;
use JmapClient\Exceptions\InvalidParameterTypeException;
use JmapClient\Requests\Mail\MailboxParameters;
use JmapClient\Requests\Mail\MailImport;
use JmapClient\Requests\Mail\MailParameters;
use JmapClient\Requests\RequestBundle;
use PHPUnit\Framework\TestCase;

class MailImportTest extends TestCase
{
    public function testImportSerializesEmails(): void
    {
        $request = new MailImport('account-1', 'import-1');
        $request->state('s1');
        $request->import('k1', 'blob-1')->in('mailbox-1')->seen()->received(new DateTimeImmutable('2026-11-12T12:00:00+01:00'));
        $request->import('k2', 'blob-2', (new MailParameters())->in('mailbox-2'))->flagged();

        $this->assertSame([
            'using' => ['urn:ietf:params:jmap:core', 'urn:ietf:params:jmap:mail'],
            'methodCalls' => [[
                'Email/import',
                [
                    'accountId' => 'account-1',
                    'ifInState' => 's1',
                    'emails' => [
                        'k1' => [
                            'blobId' => 'blob-1',
                            'mailboxIds' => ['mailbox-1' => true],
                            'keywords' => ['$seen' => true],
                            'receivedAt' => '2026-11-12T11:00:00Z',
                        ],
                        'k2' => [
                            'mailboxIds' => ['mailbox-2' => true],
                            'blobId' => 'blob-2',
                            'keywords' => ['$flagged' => true],
                        ],
                    ],
                ],
                'import-1',
            ]],
        ], json_decode((new RequestBundle($request))->jsonEncode(), true, 512, JSON_THROW_ON_ERROR));
    }

    public function testNumericIdsAreEncodedAsMap(): void
    {
        $request = new MailImport('account-1', 'import-1');
        $request->import('0', 'blob-1');

        $this->assertSame('["Email/import",{"accountId":"account-1","emails":{"0":{"blobId":"blob-1"}}},"import-1"]', $request->jsonEncode());
    }

    public function testImportRejectsOtherParameterTypes(): void
    {
        $this->expectException(InvalidParameterTypeException::class);

        (new MailImport('account-1'))->import('k1', 'blob-1', new MailboxParameters());
    }
}
