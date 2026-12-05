<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Mail;

use JmapClient\Enums\Mail\MailSignatureType;
use JmapClient\Requests\Mail\MailIdentityParameters;
use PHPUnit\Framework\TestCase;

class MailIdentityParametersTest extends TestCase
{
    private object $parameters;

    private MailIdentityParameters $identity;

    protected function setUp(): void
    {
        $parameters = null;

        $this->identity = new MailIdentityParameters($parameters);
        $this->identity->bind($parameters);
        $this->parameters = $parameters;
    }

    public function testSignatureSetsTheMatchingProperty(): void
    {
        $this->identity
            ->signature('Jane', MailSignatureType::Plain)
            ->signature('<p>Jane</p>', MailSignatureType::Html);

        $this->assertEquals((object) [
            'textSignature' => 'Jane',
            'htmlSignature' => '<p>Jane</p>',
        ], $this->parameters);
    }
}
