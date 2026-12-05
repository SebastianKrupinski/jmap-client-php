<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Mail;

use JmapClient\Enums\Mail\MailSignatureType;
use JmapClient\Responses\Mail\MailIdentityParameters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MailIdentityParametersTest extends TestCase
{
    public function testReadsAllIdentityProperties(): void
    {
        $identity = new MailIdentityParameters([
            'id' => 'identity-1',
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'replyTo' => [['name' => 'Support', 'email' => 'support@example.com']],
            'bcc' => [['name' => null, 'email' => 'archive@example.com']],
            'textSignature' => 'Jane',
            'htmlSignature' => '<p>Jane</p>',
            'mayDelete' => true,
        ]);

        $this->assertSame('identity-1', $identity->id());
        $this->assertSame('Jane Doe', $identity->name());
        $this->assertSame('jane@example.com', $identity->address());
        $this->assertSame([['name' => 'Support', 'email' => 'support@example.com']], $identity->reply());
        $this->assertSame([['name' => null, 'email' => 'archive@example.com']], $identity->bcc());
        $this->assertSame('Jane', $identity->signatureText());
        $this->assertSame('<p>Jane</p>', $identity->signatureHtml());
        $this->assertTrue($identity->deletable());
    }

    public static function signatureProvider(): iterable
    {
        yield 'html and text' => [['htmlSignature' => '<p>Jane</p>', 'textSignature' => 'Jane'], '<p>Jane</p>'];
        yield 'html only' => [['htmlSignature' => '<p>Jane</p>'], '<p>Jane</p>'];
        yield 'empty html falls back to text' => [['htmlSignature' => '', 'textSignature' => 'Jane'], 'Jane'];
        yield 'text only' => [['textSignature' => 'Jane'], 'Jane'];
        yield 'text "0" is kept' => [['htmlSignature' => '', 'textSignature' => '0'], '0'];
        yield 'both empty' => [['htmlSignature' => '', 'textSignature' => ''], null];
        yield 'both missing' => [[], null];
    }

    #[DataProvider('signatureProvider')]
    public function testSignaturePrefersHtmlOverText(array $response, ?string $expected): void
    {
        $identity = new MailIdentityParameters($response);

        $this->assertSame($expected, $identity->signature());
    }

    public static function typedSignatureProvider(): iterable
    {
        $both = ['htmlSignature' => '<p>Jane</p>', 'textSignature' => 'Jane'];
        yield 'plain' => [$both, MailSignatureType::Plain, 'Jane'];
        yield 'html' => [$both, MailSignatureType::Html, '<p>Jane</p>'];
        yield 'html requested, only text set' => [['textSignature' => 'Jane'], MailSignatureType::Html, null];
        yield 'plain requested, only html set' => [['htmlSignature' => '<p>Jane</p>'], MailSignatureType::Plain, null];
        yield 'empty plain is returned as is' => [['textSignature' => ''], MailSignatureType::Plain, ''];
    }

    #[DataProvider('typedSignatureProvider')]
    public function testSignatureOfType(array $response, MailSignatureType $type, ?string $expected): void
    {
        $identity = new MailIdentityParameters($response);

        $this->assertSame($expected, $identity->signature($type));
    }

    public static function deletableProvider(): iterable
    {
        yield 'may delete' => [['mayDelete' => true], true];
        yield 'may not delete' => [['mayDelete' => false], false];
        yield 'missing' => [[], false];
    }

    #[DataProvider('deletableProvider')]
    public function testDeletable(array $response, bool $expected): void
    {
        $identity = new MailIdentityParameters($response);

        $this->assertSame($expected, $identity->deletable());
    }
}
