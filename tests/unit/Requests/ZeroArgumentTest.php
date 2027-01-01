<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2027 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests;

use InvalidArgumentException;
use JmapClient\Requests\Calendar\EventParticipantParameters;
use JmapClient\Requests\Calendar\EventSet;
use JmapClient\Requests\Contacts\ContactNameParameters;
use JmapClient\Requests\Contacts\ContactParameters;
use JmapClient\Requests\Core\SubscriptionParameters;
use JmapClient\Requests\Mail\MailIdentityParameters;
use JmapClient\Requests\Mail\MailParameters;
use JmapClient\Requests\RequestBundle;
use OutOfBoundsException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ZeroArgumentTest extends TestCase
{
    public function testUpdateSerializesClearsAndPreservesUntouchedProperties(): void
    {
        $request = new EventSet('a1');
        $event = $request->update('e1');
        $event->label('Meeting')->tags('work', 'personal')->participants('p1')->name('John');
        $event->label()->participants()->tags()->recurrenceRule()->timeless(false)->priority(0);

        $data = json_decode((new RequestBundle($request))->jsonEncode(), true, 512, JSON_THROW_ON_ERROR);
        $update = $data['methodCalls'][0][1]['update']['e1'];
        foreach (['title', 'participants', 'keywords', 'recurrenceRule'] as $key) {
            self::assertArrayHasKey($key, $update);
            self::assertNull($update[$key]);
        }
        self::assertFalse($update['showWithoutTime']);
        self::assertSame(0, $update['priority']);
        self::assertArrayNotHasKey('start', $update);
    }

    public function testIndexedBuilderEditsFirstComponentAndRebuildsAfterClear(): void
    {
        $name = (new ContactParameters())->name(true);
        $name->components(true)->kind('given')->value('John');
        $name->components(true)->kind('surname')->value('Doe');
        $name->components(0)->value('Jane');
        $name->bind($data);
        self::assertSame(['Jane', 'Doe'], array_column($data->components, 'value'));

        $name->components()->components(true)->kind('given')->value('Sam');
        self::assertSame(['Sam'], array_column($data->components, 'value'));
        self::assertSame($name, $name->components(null));
        self::assertNull($data->components);
    }

    public static function invalidIndexes(): iterable
    {
        yield [false, InvalidArgumentException::class];
        yield [-1, OutOfBoundsException::class];
        yield [1, OutOfBoundsException::class];
        yield [4, OutOfBoundsException::class];
    }

    #[DataProvider('invalidIndexes')]
    public function testInvalidIndexesAreRejected(int|bool $index, string $exception): void
    {
        $name = new ContactNameParameters();
        $name->components(true)->value('John');
        $this->expectException($exception);
        $name->components($index);
    }

    public function testVariadicSetsReplacePreviousEntriesAndClearOnEmptySpread(): void
    {
        $contact = new ContactParameters();
        $contact->members('one', 'two')->members('three')->bind($data);
        self::assertSame(['three' => true], (array) $data->members);
        $contact->members(...[]);
        self::assertNull($data->members);

        $phone = $contact->phones('p1');
        $phone->context()->features()->bind($entry);
        self::assertArrayHasKey('contexts', (array) $entry);
        self::assertNull($entry->contexts);
        self::assertArrayHasKey('features', (array) $entry);
        self::assertNull($entry->features);
    }

    public function testVariadicListsClearWithNull(): void
    {
        (new SubscriptionParameters())->types('Email')->types()->bind($subscription);
        self::assertSame(['types' => null], (array) $subscription);

        $event = (new EventSet('a1'))->update('e1');
        $rule = $event->recurrenceRule(true);
        $rule->byMonthOfYear(1, '2L')->byHour(9, 10)->byMonthOfYear()->byHour();
        $event->patch()->bind($patch);
        self::assertObjectHasProperty('recurrenceRule/byMonth', $patch);
        self::assertObjectHasProperty('recurrenceRule/byHour', $patch);
        self::assertNull($patch->{'recurrenceRule/byMonth'});
        self::assertNull($patch->{'recurrenceRule/byHour'});
    }

    public function testClearKeyValueMaps(): void
    {
        (new ContactNameParameters())->sorting('given', 'Jane')->sorting()->bind($name);
        (new EventParticipantParameters())->send('imip', 'mailto:jane@example.com')->send()->bind($participant);
        self::assertNull($name->sortAs);
        self::assertNull($participant->sendTo);
    }

    public function testMailCollectionClears(): void
    {
        (new MailIdentityParameters())->replyTo('a@example.com')->bcc('b@example.com')->replyTo()->bcc()->bind($identity);
        self::assertSame(['replyTo' => null, 'bcc' => null], (array) $identity);

        $mail = new MailParameters();
        $mail->keyword('work')->keywords()->bind($data);
        self::assertSame(['keywords' => null], (array) $data);
        $mail->keyword('personal')->keyword();
        self::assertNull($data->keywords);
    }
}
