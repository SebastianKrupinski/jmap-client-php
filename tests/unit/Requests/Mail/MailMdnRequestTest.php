<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Mail;

use JmapClient\Enums\Mail\MailMdnActionMode;
use JmapClient\Enums\Mail\MailMdnSendingMode;
use JmapClient\Enums\Mail\MailMdnType;
use JmapClient\Exceptions\InvalidParameterTypeException;
use JmapClient\Requests\Mail\MailboxParameters;
use JmapClient\Requests\Mail\MailGet;
use JmapClient\Requests\Mail\MailMdnParameters;
use JmapClient\Requests\Mail\MailMdnParse;
use JmapClient\Requests\Mail\MailMdnSend;
use JmapClient\Requests\RequestBundle;
use PHPUnit\Framework\TestCase;

class MailMdnRequestTest extends TestCase
{
    private function decode(string $json): array
    {
        return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }

    public function testSendSerializesReceipts(): void
    {
        $request = new MailMdnSend('account-1', 'send-1');
        $request->identity('identity-1');
        $request->send('k1', 'email-1')
            ->disposition(MailMdnType::Displayed)
            ->subject('Read: Hello')
            ->bodyText('The message was displayed.')
            ->includeOriginal()
            ->reportingAgent('mail.example.com; Example')
            ->finalRecipient('rfc822; user@example.com')
            ->extension('X-Extension', 'value');
        $request->send('k2', 'email-2', (new MailMdnParameters())->disposition(
            MailMdnType::Deleted,
            MailMdnActionMode::Automatic,
            MailMdnSendingMode::Automatic
        ));

        $this->assertSame([
            'using' => ['urn:ietf:params:jmap:core', 'urn:ietf:params:jmap:mdn', 'urn:ietf:params:jmap:mail'],
            'methodCalls' => [[
                'MDN/send',
                [
                    'accountId' => 'account-1',
                    'identityId' => 'identity-1',
                    'send' => [
                        'k1' => [
                            'forEmailId' => 'email-1',
                            'disposition' => [
                                'actionMode' => 'manual-action',
                                'sendingMode' => 'mdn-sent-manually',
                                'type' => 'displayed',
                            ],
                            'subject' => 'Read: Hello',
                            'textBody' => 'The message was displayed.',
                            'includeOriginalMessage' => true,
                            'reportingUA' => 'mail.example.com; Example',
                            'finalRecipient' => 'rfc822; user@example.com',
                            'extensionFields' => ['X-Extension' => 'value'],
                        ],
                        'k2' => [
                            'disposition' => [
                                'actionMode' => 'automatic-action',
                                'sendingMode' => 'mdn-sent-automatically',
                                'type' => 'deleted',
                            ],
                            'forEmailId' => 'email-2',
                        ],
                    ],
                    'onSuccessUpdateEmail' => [
                        '#k1' => ['keywords/$mdnsent' => true],
                        '#k2' => ['keywords/$mdnsent' => true],
                    ],
                ],
                'send-1',
            ]],
        ], $this->decode((new RequestBundle($request))->jsonEncode()));
    }

    public function testCompletionUpdateAlwaysSetsMdnSent(): void
    {
        $request = new MailMdnSend('account-1');
        $request->completionUpdate('k1', ['keywords/$seen' => true]);
        $request->send('k1', 'email-1');
        $request->send('k2', 'email-2');
        $request->completionUpdate('k2', ['keywords' => ['$seen' => true]]);

        $this->assertSame([
            '#k1' => ['keywords/$mdnsent' => true, 'keywords/$seen' => true],
            '#k2' => ['keywords' => ['$mdnsent' => true, '$seen' => true]],
        ], $this->decode($request->jsonEncode())[1]['onSuccessUpdateEmail']);
    }

    public function testSendRejectsOtherParameterTypes(): void
    {
        $this->expectException(InvalidParameterTypeException::class);

        (new MailMdnSend('account-1'))->send('k1', 'email-1', new MailboxParameters());
    }

    public function testParseSerializesBlobs(): void
    {
        $request = new MailMdnParse('account-1', 'parse-1');
        $request->target('blob-1', 'blob-2');

        $this->assertSame(
            ['MDN/parse', ['accountId' => 'account-1', 'blobIds' => ['blob-1', 'blob-2']], 'parse-1'],
            $this->decode($request->jsonEncode())
        );
    }

    public function testBundleListsEachNamespaceOnce(): void
    {
        $bundle = new RequestBundle(new MailGet('account-1'), new MailMdnSend('account-1'), new MailMdnParse('account-1'));

        $this->assertSame(
            ['urn:ietf:params:jmap:core', 'urn:ietf:params:jmap:mail', 'urn:ietf:params:jmap:mdn'],
            $bundle->jsonSerialize()['using']
        );
    }
}
