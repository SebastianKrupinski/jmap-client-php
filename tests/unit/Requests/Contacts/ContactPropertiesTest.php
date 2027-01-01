<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Contacts;

use JmapClient\Enums\Contacts\ContactContext;
use JmapClient\Enums\Contacts\ContactPhoneticSystem;
use JmapClient\Requests\Contacts\ContactParameters;
use PHPUnit\Framework\TestCase;

class ContactPropertiesTest extends TestCase
{
    private ContactParameters $contact;

    protected function setUp(): void
    {
        $this->contact = new ContactParameters();
    }

    public function testOnlineServices(): void
    {
        $this->contact->onlineServices('o1')->service('Mastodon')->uri('https://example.social/@ada')->user('@ada')->context(ContactContext::Work)->priority(1)->label('social');

        $this->assertSame(
            ['o1' => ['@type' => 'OnlineService', 'service' => 'Mastodon', 'uri' => 'https://example.social/@ada', 'user' => '@ada', 'contexts' => ['work' => true], 'pref' => 1, 'label' => 'social']],
            $this->sent('onlineServices'),
        );
    }

    public function testPreferredLanguages(): void
    {
        $this->contact->preferredLanguages('l1')->language('en')->context('work')->priority(2);

        $this->assertSame(['l1' => ['@type' => 'LanguagePref', 'language' => 'en', 'contexts' => ['work' => true], 'pref' => 2]], $this->sent('preferredLanguages'));
    }

    public function testMediaType(): void
    {
        $this->contact->media('m1')->uri('data:,x')->mediaType('image/png');

        $this->assertSame('image/png', $this->sent('media')['m1']['mediaType']);
    }

    public function testNoteAuthor(): void
    {
        $this->contact->notes('n1')->contents('Hello')->author(true)->name('Charles')->uri('mailto:charles@example.com');

        $this->assertSame(['@type' => 'Author', 'name' => 'Charles', 'uri' => 'mailto:charles@example.com'], $this->sent('notes')['n1']['author']);
    }

    public function testComponent(): void
    {
        $this->contact->name(true)->components(true)->type('NameComponent')->kind('given')->value('Ada')->phonetic('ay-da');

        $this->assertSame([['@type' => 'NameComponent', 'kind' => 'given', 'value' => 'Ada', 'phonetic' => 'ay-da']], $this->sent('name')['components']);
    }

    public function testAddress(): void
    {
        $this->contact->addresses('a1')->coordinatesUri('geo:51.5,-0.13')->priority(3);

        $this->assertSame(['@type' => 'Address', 'coordinates' => 'geo:51.5,-0.13', 'pref' => 3], $this->sent('addresses')['a1']);
    }

    public function testTagsEmpty(): void
    {
        $this->contact->tags();
        $this->contact->bind($parameters);

        $this->assertObjectHasProperty('keywords', $parameters);
        $this->assertNull($parameters->keywords);
    }

    public function testNamePhonetics(): void
    {
        $this->contact->name(true)->phoneticScript('Latn')->phoneticSystem(ContactPhoneticSystem::Ipa);

        $this->assertSame(['@type' => 'Name', 'phoneticScript' => 'Latn', 'phoneticSystem' => 'ipa'], $this->sent('name'));
    }

    private function sent(string $property): array
    {
        $this->contact->bind($parameters);

        return json_decode(json_encode($parameters), true)[$property];
    }
}
