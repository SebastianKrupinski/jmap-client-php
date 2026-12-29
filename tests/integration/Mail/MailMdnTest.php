<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Integration\Mail;

use JmapClient\Client;
use JmapClient\Enums\Mail\MailMdnActionMode;
use JmapClient\Enums\Mail\MailMdnSendingMode;
use JmapClient\Enums\Mail\MailMdnType;
use JmapClient\Requests\Mail\MailboxSet as MailboxSetRequest;
use JmapClient\Requests\Mail\MailGet as MailGetRequest;
use JmapClient\Requests\Mail\MailIdentitySet as MailIdentitySetRequest;
use JmapClient\Requests\Mail\MailImport as MailImportRequest;
use JmapClient\Requests\Mail\MailMdnParse as MailMdnParseRequest;
use JmapClient\Requests\Mail\MailMdnSend as MailMdnSendRequest;
use JmapClient\Responses\Mail\MailMdnParse as MailMdnParseResponse;
use JmapClient\Responses\Mail\MailMdnSend as MailMdnSendResponse;
use JmapClient\Responses\ResponseException;
use JmapClient\Session\Account;
use JmapClient\Tests\Integration\ClientFactory;
use PHPUnit\Framework\TestCase;

class MailMdnTest extends TestCase
{
    private Client $client;
    private Account $account;
    private string $address;
    private ?string $identityId = null;
    private ?string $mailboxId = null;

    public function setUp(): void
    {
        parent::setUp();
        $this->client = ClientFactory::instance('service1');
        $this->client->connect();
        if (!$this->client->sessionCapable('mdn')) {
            $this->markTestSkipped('Server does not support read receipts');
        }
        $this->account = $this->client->sessionAccountDefault('mail');
        $this->address = ClientFactory::identifier('service1');

        // construct create requests for the sending identity and a mailbox
        $identityId = uniqid();
        $mailboxId = uniqid();
        $r0 = new MailIdentitySetRequest($this->account->id());
        $r0->create($identityId)->name('Test Receipt Identity ' . $identityId)->address($this->address);
        $r1 = new MailboxSetRequest($this->account->id());
        $r1->create($mailboxId)->label('Test Mail Receipt ' . $mailboxId);

        // transceive
        $bundle = $this->client->perform([$r0, $r1]);
        $this->identityId = $bundle->response(0)->createSuccess($identityId)['id'] ?? null;
        $this->mailboxId = $bundle->response(1)->createSuccess($mailboxId)['id'] ?? null;
        $this->assertNotNull($this->identityId, json_encode($bundle->response(0)->createFailure($identityId)?->getError()));
        $this->assertNotNull($this->mailboxId, json_encode($bundle->response(1)->createFailure($mailboxId)?->getError()));
    }

    public function tearDown(): void
    {
        parent::tearDown();
        if ($this->mailboxId !== null) {
            $r0 = new MailboxSetRequest($this->account->id());
            $r0->destroyContents(true);
            $r0->delete($this->mailboxId);
            $this->client->perform([$r0]);
        }
        if ($this->identityId !== null) {
            $r1 = new MailIdentitySetRequest($this->account->id());
            $r1->delete($this->identityId);
            $this->client->perform([$r1]);
        }
    }

    private function upload(string ...$lines): string
    {
        $message = implode("\r\n", $lines);
        $result = json_decode($this->client->upload($this->account->id(), 'message/rfc822', $message), true);
        $this->assertArrayHasKey('blobId', $result, 'Upload did not return a blobId');
        return $result['blobId'];
    }

    /**
     * Import a message that asks for a receipt to the local user, so delivery stays local
     */
    private function import(string $messageId): string
    {
        $blobId = $this->upload(
            'From: ' . $this->address,
            'To: ' . $this->address,
            'Subject: Test Mail Receipt',
            'Date: Thu, 12 Nov 2026 12:00:00 +0100',
            'Message-ID: ' . $messageId,
            'Disposition-Notification-To: ' . $this->address,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=utf-8',
            '',
            'Mail receipt test body.',
            ''
        );
        $r0 = new MailImportRequest($this->account->id());
        $r0->import('m1', $blobId)->in($this->mailboxId);
        $response = $this->client->perform([$r0])->first();
        $result = $response->createSuccess('m1');
        $this->assertNotNull($result, json_encode($response->createFailure('m1')?->getError()));
        return $result['id'];
    }

    private function send(string $emailId): MailMdnSendResponse
    {
        $r0 = new MailMdnSendRequest($this->account->id());
        $r0->identity($this->identityId);
        $r0->send('r1', $emailId)->disposition(MailMdnType::Displayed)->bodyText('The message was displayed.');
        $response = $this->client->perform([$r0])->first();
        $this->assertInstanceOf(
            MailMdnSendResponse::class,
            $response,
            $response instanceof ResponseException ? $response->type() . ': ' . $response->description() : ''
        );
        return $response;
    }

    public function testMailMdnSend(): void
    {
        $messageId = '<' . uniqid('receipt-', true) . '@example1.com>';
        $emailId = $this->import($messageId);

        // verify the receipt was sent
        $response = $this->send($emailId);
        $receipt = $response->sendSuccess('r1');
        $this->assertNotNull($receipt, json_encode($response->sendFailure('r1')?->getError()));
        $this->assertFalse($response->failures());
        $this->assertSame($messageId, $receipt->originalMessageId());
        $this->assertStringContainsString($this->address, (string)$receipt->finalRecipient());

        // verify the message was marked
        $r0 = new MailGetRequest($this->account->id());
        $r0->target($emailId);
        $r0->property('id', 'keywords');
        $mail = $this->client->perform([$r0])->first()->object(0);
        $this->assertArrayHasKey('$mdnsent', (array)$mail->parameter('keywords'));

        // verify a second receipt is rejected
        $response = $this->send($emailId);
        $this->assertNull($response->sendSuccess('r1'));
        $this->assertSame('mdnAlreadySent', $response->sendFailure('r1')?->getType());
    }

    public function testMailMdnParse(): void
    {
        $receiptId = $this->upload(
            'From: ' . $this->address,
            'To: ' . $this->address,
            'Subject: Read: Hello',
            'Date: Thu, 12 Nov 2026 12:00:00 +0100',
            'MIME-Version: 1.0',
            'Content-Type: multipart/report; report-type=disposition-notification; boundary="b1"',
            '',
            '--b1',
            'Content-Type: text/plain; charset=utf-8',
            '',
            'The message was displayed.',
            '--b1',
            'Content-Type: message/disposition-notification',
            '',
            'Final-Recipient: rfc822; ' . $this->address,
            'Original-Message-ID: <original@example1.com>',
            'Disposition: manual-action/MDN-sent-manually; displayed',
            '',
            '--b1--',
            ''
        );
        $messageId = $this->upload('From: ' . $this->address, 'Subject: Not a receipt', '', 'Body', '');

        // construct parse request
        $r0 = new MailMdnParseRequest($this->account->id());
        $r0->target($receiptId, $messageId);
        $response = $this->client->perform([$r0])->first();
        $this->assertInstanceOf(
            MailMdnParseResponse::class,
            $response,
            $response instanceof ResponseException ? $response->type() . ': ' . $response->description() : ''
        );

        // verify the receipt was parsed and the other message was not
        $receipt = $response->object($receiptId);
        $this->assertNotNull($receipt);
        $this->assertSame('Read: Hello', $receipt->subject());
        $this->assertSame(MailMdnType::Displayed, $receipt->type());
        $this->assertSame(MailMdnActionMode::Manual, $receipt->actionMode());
        $this->assertSame(MailMdnSendingMode::Manual, $receipt->sendingMode());
        $this->assertSame('<original@example1.com>', $receipt->originalMessageId());
        $this->assertSame([$messageId], $response->notParsable());
    }
}
