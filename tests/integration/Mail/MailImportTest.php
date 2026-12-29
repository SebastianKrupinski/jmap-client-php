<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Integration\Mail;

use DateTimeImmutable;
use JmapClient\Client;
use JmapClient\Requests\Mail\MailboxSet as MailboxSetRequest;
use JmapClient\Requests\Mail\MailGet as MailGetRequest;
use JmapClient\Requests\Mail\MailImport as MailImportRequest;
use JmapClient\Responses\Mail\MailImport as MailImportResponse;
use JmapClient\Responses\ResponseException;
use JmapClient\Session\Account;
use JmapClient\Tests\Integration\ClientFactory;
use PHPUnit\Framework\TestCase;

class MailImportTest extends TestCase
{
    private Client $client;
    private Account $account;
    private ?string $mailboxId = null;

    public function setUp(): void
    {
        parent::setUp();
        $this->client = ClientFactory::instance('service1');
        $this->client->connect();
        $this->account = $this->client->sessionAccountDefault('mail');

        // construct mailbox create request
        $mailboxId = uniqid();
        $r0 = new MailboxSetRequest($this->account->id());
        $r0->create($mailboxId)->label('Test Mail Import ' . $mailboxId);

        // transceive
        $bundle = $this->client->perform([$r0]);
        $result = $bundle->first()->createSuccess($mailboxId);
        $this->assertNotNull($result, json_encode($bundle->first()->createFailure($mailboxId)?->getError()));
        $this->mailboxId = $result['id'];
    }

    public function tearDown(): void
    {
        parent::tearDown();
        if ($this->mailboxId !== null) {
            // construct mailbox delete request (removes all contained emails)
            $r0 = new MailboxSetRequest($this->account->id());
            $r0->destroyContents(true);
            $r0->delete($this->mailboxId);
            $this->client->perform([$r0]);
        }
    }

    private function upload(string $subject): string
    {
        $message = implode("\r\n", [
            'From: User Two <user2@example1.com>',
            'To: User One <user1@example1.com>',
            'Subject: ' . $subject,
            'Date: Thu, 12 Nov 2026 12:00:00 +0100',
            'Message-ID: <' . uniqid('import-', true) . '@example1.com>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=utf-8',
            '',
            'Mail import test body.',
            '',
        ]);
        $result = json_decode($this->client->upload($this->account->id(), 'message/rfc822', $message), true);
        $this->assertArrayHasKey('blobId', $result, 'Upload did not return a blobId');
        return $result['blobId'];
    }

    private function import(MailImportRequest $request): MailImportResponse
    {
        $response = $this->client->perform([$request])->first();
        $this->assertInstanceOf(
            MailImportResponse::class,
            $response,
            $response instanceof ResponseException ? $response->type() . ': ' . $response->description() : ''
        );
        return $response;
    }

    public function testMailImport(): void
    {
        $subject = 'Test Mail Import ' . uniqid();
        $importId = uniqid();

        // construct import request for the uploaded message
        $r0 = new MailImportRequest($this->account->id());
        $r0->import($importId, $this->upload($subject))
            ->in($this->mailboxId)
            ->flagged()
            ->received(new DateTimeImmutable('2026-11-12T11:30:00Z'));

        // verify import response
        $response = $this->import($r0);
        $result = $response->createSuccess($importId);
        $this->assertNotNull($result, json_encode($response->createFailure($importId)?->getError()));
        foreach (['id', 'blobId', 'threadId', 'size'] as $property) {
            $this->assertArrayHasKey($property, $result);
        }
        $this->assertNotSame('', $response->stateNew());

        // verify the message was parsed and the import properties were applied
        $r1 = new MailGetRequest($this->account->id());
        $r1->target($result['id']);
        $r1->property('id', 'subject', 'mailboxIds', 'keywords', 'receivedAt');
        $mail = $this->client->perform([$r1])->first()->object(0);
        $this->assertNotNull($mail);
        $this->assertSame($subject, $mail->subject());
        $this->assertContains($this->mailboxId, $mail->in());
        $this->assertTrue($mail->flagged());
        $this->assertSame(
            (new DateTimeImmutable('2026-11-12T11:30:00Z'))->getTimestamp(),
            $mail->received()?->getTimestamp()
        );
    }

    public function testMailImportReportsEachFailure(): void
    {
        $validId = 'valid';
        $invalidId = 'invalid';

        // construct import request with one valid email and one without a mailbox
        $r0 = new MailImportRequest($this->account->id());
        $r0->import($validId, $this->upload('Test Mail Import Valid'))->in($this->mailboxId);
        $r0->import($invalidId, $this->upload('Test Mail Import Invalid'));

        // verify only the email without a mailbox was rejected
        $response = $this->import($r0);
        $this->assertNotNull($response->createSuccess($validId), json_encode($response->createFailure($validId)?->getError()));
        $this->assertNull($response->createSuccess($invalidId));
        $this->assertTrue($response->failures());
        $this->assertSame('invalidProperties', $response->createFailure($invalidId)?->getType());
    }
}
