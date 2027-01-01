<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Contacts;

use JmapClient\Enums\Contacts\ContactContext;
use JmapClient\Enums\Contacts\ContactPhoneticSystem;
use JmapClient\Enums\Contacts\ContactResourceKind;
use JmapClient\Responses\Contacts\ContactParameters;
use PHPUnit\Framework\TestCase;

class ContactPropertiesTest extends TestCase
{
    public function testOnlineServices(): void
    {
        $service = (new ContactParameters(['onlineServices' => ['o1' => [
            '@type' => 'OnlineService', 'service' => 'Mastodon', 'uri' => 'https://example.social/@ada', 'user' => '@ada', 'contexts' => ['work' => true], 'pref' => 1, 'label' => 'social',
        ]]]))->onlineServices()['o1'];

        $this->assertSame('OnlineService', $service->type());
        $this->assertSame('Mastodon', $service->service());
        $this->assertSame('https://example.social/@ada', $service->uri());
        $this->assertSame('@ada', $service->user());
        $this->assertSame([ContactContext::Work], $service->context());
        $this->assertSame(1, $service->priority());
        $this->assertSame('social', $service->label());
    }

    public function testPreferredLanguages(): void
    {
        $language = (new ContactParameters(['preferredLanguages' => ['l1' => ['language' => 'en', 'pref' => 2]]]))->preferredLanguages()['l1'];

        $this->assertSame('en', $language->language());
        $this->assertSame([], $language->context());
        $this->assertSame(2, $language->priority());
    }

    public function testMissing(): void
    {
        $this->assertSame([], (new ContactParameters([]))->onlineServices());
        $this->assertSame([], (new ContactParameters([]))->preferredLanguages());
    }

    public function testMedia(): void
    {
        $media = (new ContactParameters(['media' => ['m1' => ['kind' => 'photo', 'uri' => 'data:,x', 'mediaType' => 'image/png']]]))->media()['m1'];

        $this->assertSame(ContactResourceKind::Photo, $media->kind());
        $this->assertSame('data:,x', $media->uri());
        $this->assertSame('image/png', $media->mediaType());
    }

    public function testNoteAuthor(): void
    {
        $notes = (new ContactParameters(['notes' => [
            'n1' => ['note' => 'Hello', 'author' => ['name' => 'Charles', 'uri' => 'mailto:charles@example.com']],
            'n2' => ['note' => 'Hello'],
        ]]))->notes();

        $this->assertSame('Charles', $notes['n1']->author()?->name());
        $this->assertSame('mailto:charles@example.com', $notes['n1']->author()?->uri());
        $this->assertNull($notes['n2']->author());
    }

    public function testOrganizationUnitType(): void
    {
        $organization = (new ContactParameters(['organizations' => ['o1' => ['units' => [['@type' => 'OrgUnit', 'name' => 'Engines']]]]]))->organizations()['o1'];

        $this->assertSame('OrgUnit', $organization->units()[0]->type());
    }

    public function testComponentPhonetic(): void
    {
        $contact = new ContactParameters(['name' => ['components' => [['kind' => 'given', 'value' => 'Ada', 'phonetic' => 'ay-da']]]]);

        $this->assertSame('ay-da', $contact->name()?->components()[0]->phonetic());
    }

    public function testAddress(): void
    {
        $addresses = (new ContactParameters(['addresses' => [
            'a1' => ['timeZone' => 'Europe/London', 'pref' => '3'],
            'a2' => ['timeZone' => 'Nope/Zone'],
        ]]))->addresses();

        $this->assertSame('Europe/London', $addresses['a1']->timeZone()?->getName());
        $this->assertSame(3, $addresses['a1']->priority());
        $this->assertNull($addresses['a2']->timeZone());
        $this->assertNull($addresses['a2']->priority());
    }

    public function testNamePhonetics(): void
    {
        $name = (new ContactParameters(['name' => ['phoneticScript' => 'Latn', 'phoneticSystem' => 'ipa']]))->name();

        $this->assertSame('Latn', $name?->phoneticScript());
        $this->assertSame(ContactPhoneticSystem::Ipa, $name->phoneticSystem());
        $this->assertSame('custom', (new ContactParameters(['name' => ['phoneticSystem' => 'custom']]))->name()?->phoneticSystem());
        $this->assertNull((new ContactParameters(['name' => []]))->name()?->phoneticSystem());
    }
}
