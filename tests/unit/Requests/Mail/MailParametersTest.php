<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Mail;

use DateTimeImmutable;
use DateTimeZone;
use JmapClient\Requests\Mail\MailParameters;
use JmapClient\Requests\Mail\MailPart;
use JmapClient\Requests\Mail\MailSet;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MailParametersTest extends TestCase
{
    private object $parameters;

    private MailParameters $mail;

    protected function setUp(): void
    {
        $parameters = null;

        $this->mail = new MailParameters($parameters);
        $this->mail->bind($parameters);
        $this->parameters = $parameters;
    }

    public function testKeywordSetIsTrueRemovedIsNull(): void
    {
        $this->mail->keyword('$seen');
        $this->mail->keyword('$flagged', false);
        $this->mail->draft(false);

        $this->assertSame(['$seen' => true, '$flagged' => null, '$draft' => null], (array) $this->parameters->keywords);
    }

    public function testPatchRemovesAKeywordWithNull(): void
    {
        $set = new MailSet('account');
        $set->patch('e1', (new MailParameters())->seen()->flagged(false));

        $update = json_decode(json_encode($set->jsonSerialize()), true)[1]['update']['e1'];

        $this->assertSame(['keywords/$seen' => true, 'keywords/$flagged' => null], $update);
    }

    public function testIn(): void
    {
        $this->mail
            ->in('mailbox-1')
            ->in('mailbox-2');

        $this->assertEquals((object) [
            'mailbox-1' => true,
            'mailbox-2' => true,
        ], $this->parameters->mailboxIds);
    }

    public function testHeaders(): void
    {
        $this->mail->headers([
            'Subject' => 'Example subject',
            'X-Test' => 'Header value',
        ]);

        $this->assertSame('Example subject', $this->parameters->{'header:Subject:asRaw'});
        $this->assertSame('Header value', $this->parameters->{'header:X-Test:asRaw'});
    }

    public function testHeaderReplacesSameHeaderInAnyCase(): void
    {
        $this->mail
            ->header('subject', ' First')
            ->header('Subject', ' Second');

        $this->assertSame(['header:Subject:asRaw' => ' Second'], get_object_vars($this->parameters));
    }

    public function testHeaderReplacesParsedProperties(): void
    {
        $this->mail
            ->messageId('<m@example.com>')
            ->inReplyTo('<r@example.com>')
            ->references('<r@example.com>')
            ->sent(new DateTimeImmutable('2026-01-01T10:00:00+01:00'))
            ->sender('sender@example.com')
            ->from('from@example.com')
            ->to('to@example.com')
            ->cc('cc@example.com')
            ->bcc('bcc@example.com')
            ->replyTo('reply@example.com')
            ->subject('Subject');

        $headers = [
            'Message-ID' => ' <m2@example.com>',
            'In-Reply-To' => ' <r2@example.com>',
            'References' => ' <r2@example.com>',
            'Date' => ' Thu, 01 Jan 2026 10:00:00 +0100',
            'Sender' => ' sender2@example.com',
            'From' => ' from2@example.com',
            'To' => ' to2@example.com',
            'Cc' => ' cc2@example.com',
            'Bcc' => ' bcc2@example.com',
            'Reply-To' => ' reply2@example.com',
            'Subject' => ' Subject 2',
        ];
        $this->mail->headers($headers);

        $expected = [];
        foreach ($headers as $name => $value) {
            $expected["header:$name:asRaw"] = $value;
        }
        $this->assertSame($expected, get_object_vars($this->parameters));
    }

    public function testHeaderRepeated(): void
    {
        $this->mail->header('X-Tag', ' one')->header('x-tag', [' two', ' three']);
        $this->assertSame(['header:x-tag:asRaw:all' => [' two', ' three']], get_object_vars($this->parameters));

        $this->mail->headers(['X-Tag' => ' four', 'X-Other' => [' five']]);
        $this->assertSame(['header:X-Tag:asRaw' => ' four', 'header:X-Other:asRaw:all' => [' five']], get_object_vars($this->parameters));

        $this->mail->header('X-Other', []);
        $this->assertSame(['header:X-Tag:asRaw' => ' four'], get_object_vars($this->parameters));
    }

    public static function parsedPropertyProvider(): array
    {
        return [
            'messageId' => ['messageId', ['<m@example.com>'], 'message-id'],
            'inReplyTo' => ['inReplyTo', ['<r@example.com>'], 'in-reply-to'],
            'references' => ['references', ['<r@example.com>'], 'references'],
            'sent' => ['sent', [new DateTimeImmutable('2026-01-01T10:00:00+01:00')], 'date'],
            'sender' => ['sender', ['sender@example.com'], 'sender'],
            'from' => ['from', ['from@example.com'], 'from'],
            'to' => ['to', ['to@example.com'], 'to'],
            'cc' => ['cc', ['cc@example.com'], 'cc'],
            'bcc' => ['bcc', ['bcc@example.com'], 'bcc'],
            'replyTo' => ['replyTo', ['reply@example.com'], 'reply-to'],
            'subject' => ['subject', ['Subject'], 'subject'],
        ];
    }

    #[DataProvider('parsedPropertyProvider')]
    public function testParsedPropertyReplacesHeader(string $method, array $arguments, string $header): void
    {
        $this->parameters->{"header:$header:asRaw"} = ' raw';
        $this->parameters->{'header:X-Other:asRaw'} = ' other';

        $this->mail->$method(...$arguments);

        $this->assertObjectNotHasProperty("header:$header:asRaw", $this->parameters);
        $this->assertSame(' other', $this->parameters->{'header:X-Other:asRaw'});
    }

    public function testBodyTextReplacesContentTypeHeader(): void
    {
        $this->mail->bodyPartStructure()->header('Content-Type', ' text/html');
        $this->mail->bodyTextPlain('Body', 'part-1');

        $this->assertSame('text/plain', $this->parameters->bodyStructure->type);
        $this->assertObjectNotHasProperty('header:Content-Type:asRaw', $this->parameters->bodyStructure);
    }

    public function testMessageId(): void
    {
        $this->mail
            ->messageId('<message-1@example.com>')
            ->messageId('<message-2@example.com>');

        $this->assertSame([
            '<message-1@example.com>',
            '<message-2@example.com>',
        ], $this->parameters->messageId);
    }

    public function testInReplyTo(): void
    {
        $this->mail
            ->inReplyTo('<reply-1@example.com>')
            ->inReplyTo('<reply-2@example.com>');

        $this->assertSame([
            '<reply-1@example.com>',
            '<reply-2@example.com>',
        ], $this->parameters->inReplyTo);
    }

    public function testReferences(): void
    {
        $this->mail
            ->references('<ref-1@example.com>')
            ->references('<ref-2@example.com>');

        $this->assertSame([
            '<ref-1@example.com>',
            '<ref-2@example.com>',
        ], $this->parameters->references);
    }

    public function testReceived(): void
    {
        $this->mail->received(new DateTimeImmutable('2026-05-01 07:22:33', new DateTimeZone('America/Toronto')));

        // receivedAt is a UTCDate, so the date is converted to UTC
        $this->assertSame('2026-05-01T11:22:33Z', $this->parameters->receivedAt);
    }

    public function testSent(): void
    {
        $this->mail->sent(new DateTimeImmutable('2026-05-01 12:11:12', new DateTimeZone('Europe/Warsaw')));

        // sentAt is a Date, so the date keeps its UTC offset
        $this->assertSame('2026-05-01T12:11:12+02:00', $this->parameters->sentAt);
    }

    public function testSender(): void
    {
        $this->mail->sender('sender@example.com', 'Example Sender');

        $this->assertCount(1, $this->parameters->sender);
        $this->assertSame('Example Sender', $this->parameters->sender[0]->name);
        $this->assertSame('sender@example.com', $this->parameters->sender[0]->email);
    }

    public function testFrom(): void
    {
        $this->mail->from('from@example.com', 'From Sender');

        $this->assertCount(1, $this->parameters->from);
        $this->assertSame('From Sender', $this->parameters->from[0]->name);
        $this->assertSame('from@example.com', $this->parameters->from[0]->email);
    }

    public function testTo(): void
    {
        $this->mail->to('to@example.com', 'To Recipient');

        $this->assertCount(1, $this->parameters->to);
        $this->assertSame('To Recipient', $this->parameters->to[0]->name);
        $this->assertSame('to@example.com', $this->parameters->to[0]->email);
    }

    public function testCc(): void
    {
        $this->mail->cc('cc@example.com', 'Copy Recipient');

        $this->assertCount(1, $this->parameters->cc);
        $this->assertSame('Copy Recipient', $this->parameters->cc[0]->name);
        $this->assertSame('cc@example.com', $this->parameters->cc[0]->email);
    }

    public function testBcc(): void
    {
        $this->mail->bcc('bcc@example.com', 'Blind Recipient');

        $this->assertCount(1, $this->parameters->bcc);
        $this->assertSame('Blind Recipient', $this->parameters->bcc[0]->name);
        $this->assertSame('bcc@example.com', $this->parameters->bcc[0]->email);
    }

    public function testReplyTo(): void
    {
        $this->mail->replyTo('reply@example.com', 'Reply Recipient');

        $this->assertCount(1, $this->parameters->replyTo);
        $this->assertSame('Reply Recipient', $this->parameters->replyTo[0]->name);
        $this->assertSame('reply@example.com', $this->parameters->replyTo[0]->email);
    }

    public function testSubject(): void
    {
        $this->mail->subject('Example subject');

        $this->assertSame('Example subject', $this->parameters->subject);
    }

    public function testBodyText(): void
    {
        $this->mail->bodyText('Body content', 'text/plain', 'part-1');

        $this->assertSame('part-1', $this->parameters->bodyStructure->partId);
        $this->assertSame('text/plain', $this->parameters->bodyStructure->type);
        $this->assertSame('Body content', $this->parameters->bodyValues->{'part-1'}->value);
        $this->assertFalse($this->parameters->bodyValues->{'part-1'}->isTruncated);
        $this->assertFalse($this->parameters->bodyValues->{'part-1'}->isEncodingProblem);
    }

    public function testBodyTextPlain(): void
    {
        $this->mail->bodyTextPlain('Plain body', 'plain-part');

        $this->assertSame('plain-part', $this->parameters->bodyStructure->partId);
        $this->assertSame('text/plain', $this->parameters->bodyStructure->type);
        $this->assertSame('Plain body', $this->parameters->bodyValues->{'plain-part'}->value);
    }

    public function testBodyTextHtml(): void
    {
        $this->mail->bodyTextHtml('<p>Hello world</p>', 'html-part');

        $this->assertSame('html-part', $this->parameters->bodyStructure->partId);
        $this->assertSame('text/html', $this->parameters->bodyStructure->type);
        $this->assertSame('<p>Hello world</p>', $this->parameters->bodyValues->{'html-part'}->value);
    }

    public function testBodyPartStructure(): void
    {
        $part = $this->mail->bodyPartStructure();
        $part->id('body-part')->type('multipart/alternative')->header('Content-Language', 'en');

        $this->assertInstanceOf(MailPart::class, $part);
        $this->assertSame('body-part', $this->parameters->bodyStructure->partId);
        $this->assertSame('multipart/alternative', $this->parameters->bodyStructure->type);
        $this->assertSame('en', $this->parameters->bodyStructure->{'header:Content-Language:asRaw'});
        $this->assertObjectNotHasProperty('headers', $this->parameters->bodyStructure);
    }

    public function testBodyPartValue(): void
    {
        $this->mail->bodyPartValue('part-1', 'Body value', true, true);

        $this->assertSame('Body value', $this->parameters->bodyValues->{'part-1'}->value);
        $this->assertTrue($this->parameters->bodyValues->{'part-1'}->isTruncated);
        $this->assertTrue($this->parameters->bodyValues->{'part-1'}->isEncodingProblem);
    }

    public function testBodyPartValues(): void
    {
        $this->mail->bodyPartValues([
            'part-1' => (object) [
                'value' => 'Body value',
                'isTruncated' => false,
                'isEncodingProblem' => false,
            ],
            'part-2' => (object) [
                'value' => '<p>HTML body</p>',
                'isTruncated' => true,
                'isEncodingProblem' => false,
            ],
        ]);

        $this->assertSame('Body value', $this->parameters->bodyValues->{'part-1'}->value);
        $this->assertTrue($this->parameters->bodyValues->{'part-2'}->isTruncated);
    }

    public function testAttachment(): void
    {
        $attachment = $this->mail->attachment([
            'blobId' => 'attachment-blob',
            'type' => 'application/pdf',
            'name' => 'file.pdf',
            'size' => 1234,
        ]);

        $this->assertInstanceOf(MailPart::class, $attachment);
        $this->assertCount(1, $this->parameters->attachments);
        $this->assertSame('attachment-blob', $this->parameters->attachments[0]->blobId);
        $this->assertSame('application/pdf', $this->parameters->attachments[0]->type);
        $this->assertSame('file.pdf', $this->parameters->attachments[0]->name);
        $this->assertSame(1234, $this->parameters->attachments[0]->size);
    }

    public function testKeywords(): void
    {
        $this->mail->keywords([
            '$draft' => true,
            '$seen' => false,
            '$flagged' => true,
            'custom-label' => true,
        ]);

        $this->assertEquals((object) [
            '$draft' => true,
            '$seen' => false,
            '$flagged' => true,
            'custom-label' => true,
        ], $this->parameters->keywords);
    }

    public function testKeyword(): void
    {
        $this->mail->keyword('custom-label', true);

        $this->assertTrue($this->parameters->keywords->{'custom-label'});
    }

    public function testDraft(): void
    {
        $this->mail->draft();

        $this->assertTrue($this->parameters->keywords->{'$draft'});
    }

    public function testSeen(): void
    {
        $this->mail->seen(false);

        // cleared, which removes the keyword: null, never false
        $this->assertNull($this->parameters->keywords->{'$seen'});
    }

    public function testFlagged(): void
    {
        $this->mail->flagged();

        $this->assertTrue($this->parameters->keywords->{'$flagged'});
    }

    public function testAnswered(): void
    {
        $this->mail->answered();

        $this->assertTrue($this->parameters->keywords->{'$answered'});
    }

    public function testForwarded(): void
    {
        $this->mail->forwarded();

        $this->assertTrue($this->parameters->keywords->{'$forwarded'});
    }

    public function testPhishing(): void
    {
        $this->mail->phishing(false);

        // cleared, which removes the keyword: null, never false
        $this->assertNull($this->parameters->keywords->{'$phishing'});
    }

    public function testJunk(): void
    {
        $this->mail->junk();

        $this->assertTrue($this->parameters->keywords->{'$junk'});
    }

    public function testNotjunk(): void
    {
        $this->mail->notjunk(false);

        // cleared, which removes the keyword: null, never false
        $this->assertNull($this->parameters->keywords->{'$notjunk'});
    }
}
