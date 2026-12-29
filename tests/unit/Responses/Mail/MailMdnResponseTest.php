<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Mail;

use JmapClient\Enums\Mail\MailMdnActionMode;
use JmapClient\Enums\Mail\MailMdnSendingMode;
use JmapClient\Enums\Mail\MailMdnType;
use JmapClient\Exceptions\Object\MdnAlreadySentException;
use JmapClient\Responses\Mail\MailMdnParameters;
use JmapClient\Responses\Mail\MailMdnParse;
use JmapClient\Responses\Mail\MailMdnSend;
use JmapClient\Responses\ResponseClasses;
use PHPUnit\Framework\TestCase;

class MailMdnResponseTest extends TestCase
{
    public function testSendResponse(): void
    {
        $class = ResponseClasses::getCommand('MDN/send');
        $this->assertSame(MailMdnSend::class, $class);

        $response = new $class(['MDN/send', [
            'accountId' => 'account-1',
            'sent' => ['k1' => ['finalRecipient' => 'rfc822; user@example.com', 'originalMessageId' => '<1@example.com>']],
            'notSent' => ['k2' => ['type' => 'mdnAlreadySent']],
        ], 'send-1']);

        $this->assertCount(1, $response->sendSuccesses());
        $this->assertSame('rfc822; user@example.com', $response->sendSuccess('k1')->finalRecipient());
        $this->assertSame('<1@example.com>', $response->sendSuccess('k1')->originalMessageId());
        $this->assertNull($response->sendSuccess('k2'));
        $this->assertTrue($response->failures());
        $this->assertSame(['k2'], array_keys($response->sendFailures()));
        $this->assertInstanceOf(MdnAlreadySentException::class, $response->sendFailures()['k2']);
        $this->assertSame('mdnAlreadySent', $response->sendFailure('k2')->getType());
        $this->assertNull($response->sendFailure('k1'));
        $this->assertInstanceOf(MdnAlreadySentException::class, $response->sendFailure('k2'));
    }

    public function testSendResponseWithNullMaps(): void
    {
        $response = new MailMdnSend(['MDN/send', ['accountId' => 'account-1', 'sent' => null, 'notSent' => null], 'send-1']);

        $this->assertSame([], $response->sendSuccesses());
        $this->assertNull($response->sendSuccess('k1'));
        $this->assertFalse($response->failures());
        $this->assertSame([], $response->sendFailures());
    }

    public function testParseResponse(): void
    {
        $class = ResponseClasses::getCommand('MDN/parse');
        $this->assertSame(MailMdnParse::class, $class);

        $response = new $class(['MDN/parse', [
            'accountId' => 'account-1',
            'parsed' => ['blob-1' => [
                'forEmailId' => 'email-1',
                'subject' => 'Read: Hello',
                'textBody' => 'The message was displayed.',
                'includeOriginalMessage' => true,
                'reportingUA' => 'mail.example.com; Example',
                'disposition' => [
                    'actionMode' => 'manual-action',
                    'sendingMode' => 'MDN-sent-manually',
                    'type' => 'displayed',
                ],
                'mdnGateway' => 'smtp; gateway.example.com',
                'originalRecipient' => 'rfc822; alias@example.com',
                'finalRecipient' => 'rfc822; user@example.com',
                'originalMessageId' => '<1@example.com>',
                'error' => ['failed'],
                'extensionFields' => ['X-Extension' => 'value'],
            ]],
            'notParsable' => ['blob-2'],
            'notFound' => ['blob-3'],
        ], 'parse-1']);

        $this->assertSame(['blob-1'], array_keys($response->objects()));
        $receipt = $response->object('blob-1');
        $this->assertInstanceOf(MailMdnParameters::class, $receipt);
        $this->assertSame('email-1', $receipt->message());
        $this->assertSame('Read: Hello', $receipt->subject());
        $this->assertSame('The message was displayed.', $receipt->bodyText());
        $this->assertTrue($receipt->includeOriginal());
        $this->assertSame('mail.example.com; Example', $receipt->reportingAgent());
        $this->assertSame(MailMdnType::Displayed, $receipt->type());
        $this->assertSame(MailMdnActionMode::Manual, $receipt->actionMode());
        $this->assertSame(MailMdnSendingMode::Manual, $receipt->sendingMode());
        $this->assertSame('smtp; gateway.example.com', $receipt->gateway());
        $this->assertSame('rfc822; alias@example.com', $receipt->originalRecipient());
        $this->assertSame('rfc822; user@example.com', $receipt->finalRecipient());
        $this->assertSame('<1@example.com>', $receipt->originalMessageId());
        $this->assertSame(['failed'], $receipt->errors());
        $this->assertSame(['X-Extension' => 'value'], $receipt->extensions());
        $this->assertNull($response->object('blob-2'));
        $this->assertSame(['blob-2'], $response->notParsable());
        $this->assertSame(['blob-3'], $response->notFound());
    }

    public function testParseResponseWithNullMaps(): void
    {
        $response = new MailMdnParse(['MDN/parse', ['accountId' => 'account-1', 'parsed' => null], 'parse-1']);

        $this->assertSame([], $response->objects());
        $this->assertNull($response->object('blob-1'));
        $this->assertSame([], $response->notParsable());
        $this->assertSame([], $response->notFound());
    }

    public function testMissingProperties(): void
    {
        $receipt = new MailMdnParameters();

        $this->assertNull($receipt->message());
        $this->assertNull($receipt->type());
        $this->assertNull($receipt->actionMode());
        $this->assertNull($receipt->sendingMode());
        $this->assertFalse($receipt->includeOriginal());
        $this->assertSame([], $receipt->errors());
        $this->assertSame([], $receipt->extensions());
    }
}
