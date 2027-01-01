<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2027 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests;

use ArgumentCountError;
use DateTimeImmutable;
use JmapClient\Requests\Calendar\CalendarParameters;
use JmapClient\Requests\Calendar\EventMutationParameters;
use JmapClient\Requests\Calendar\EventParameters;
use JmapClient\Requests\Calendar\EventSet;
use JmapClient\Requests\Contacts\AddressBookParameters;
use JmapClient\Requests\Contacts\AddressBookPermissions;
use JmapClient\Requests\Contacts\ContactParameters;
use JmapClient\Requests\Contacts\ContactSpeakToAsParameters;
use JmapClient\Requests\Files\NodeParameters;
use JmapClient\Requests\Mail\MailboxParameters;
use JmapClient\Requests\RequestBundle;
use JmapClient\Requests\Tasks\TaskListParameters;
use JmapClient\Requests\Tasks\TaskParameters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CollectionParametersTest extends TestCase
{
    public static function collections(): iterable
    {
        foreach ([EventParameters::class, TaskParameters::class] as $class) {
            yield [$class, 'participants', 'participants'];
            yield [$class, 'physicalLocations', 'locations'];
            yield [$class, 'virtualLocations', 'virtualLocations'];
            yield [$class, 'notifications', 'alerts'];
            yield [$class, 'recurrenceMutations', 'recurrenceOverrides'];
            yield [$class, 'relation', 'relatedTo'];
        }

        yield [TaskParameters::class, 'links', 'links'];
        yield [TaskListParameters::class, 'defaultAlertsWithTime', 'defaultAlertsWithTime'];
        yield [TaskListParameters::class, 'defaultAlertsWithoutTime', 'defaultAlertsWithoutTime'];

        foreach ([
            CalendarParameters::class, TaskListParameters::class, AddressBookParameters::class,
            MailboxParameters::class, NodeParameters::class,
        ] as $class) {
            yield [$class, 'sharees', 'shareWith'];
        }

        yield [ContactSpeakToAsParameters::class, 'pronouns', 'pronouns'];
        yield [ContactParameters::class, 'aliases', 'nicknames'];
        yield [ContactParameters::class, 'relations', 'relatedTo'];
        yield [ContactParameters::class, 'crypto', 'cryptoKeys'];
        foreach ([
            'addresses', 'anniversaries', 'directories', 'emails', 'links', 'media',
            'notes', 'onlineServices', 'organizations', 'phones', 'preferredLanguages', 'titles',
        ] as $property) {
            yield [ContactParameters::class, $property, $property];
        }
    }

    #[DataProvider('collections')]
    public function testClearAndRebuildCollection(string $class, string $method, string $property): void
    {
        $parameters = new $class();
        $old = $method === 'recurrenceMutations' ? new DateTimeImmutable('2026-01-01') : 'old';
        $new = $method === 'recurrenceMutations' ? new DateTimeImmutable('2026-01-02') : 'new';
        $parameters->$method($old);
        $parameters->bind($data);

        self::assertSame($parameters, $parameters->$method(null));
        self::assertObjectHasProperty($property, $data);
        self::assertNull($data->$property);

        $parameters->patch()->bind($patch);
        $entry = $parameters->$method($new);
        $key = $new instanceof DateTimeImmutable ? '2026-01-02T00:00:00' : 'new';
        self::assertSame([$key], array_keys((array) $data->$property));
        if ($method !== 'relation') {
            $entry->bind($bound);
            self::assertSame($data->{$property}->{$key}, $bound);
        }
        self::assertObjectHasProperty($property, $patch);
        self::assertNull($patch->$property);
    }

    public function testOmittingAnIdentifierDoesNotClearTheCollection(): void
    {
        $this->expectException(ArgumentCountError::class);
        (new EventParameters())->participants();
    }

    public function testShareesCanBindNewPermissionsAfterClearing(): void
    {
        $book = new AddressBookParameters();
        $rights = (new AddressBookPermissions())->read(true);
        $book->sharees('old')->write(true);
        $book->sharees(null)->sharees('new', $rights)->write(false);
        $book->bind($data);

        self::assertObjectNotHasProperty('old', $data->shareWith);
        self::assertTrue($data->shareWith->new->mayRead);
        self::assertFalse($data->shareWith->new->mayWrite);
    }

    public function testEventUpdateChainsClearsAndReplacesLocations(): void
    {
        $request = new EventSet('a1');
        $event = $request->update('e1');
        $event->participants('p1')->name('Alex');
        $event->participants(null)->notifications(null)->physicalLocations(null)
            ->physicalLocations('office')->label('Room 12');

        $data = json_decode((new RequestBundle($request))->jsonEncode(), true, 512, JSON_THROW_ON_ERROR);
        $update = $data['methodCalls'][0][1]['update']['e1'];

        self::assertArrayHasKey('participants', $update);
        self::assertNull($update['participants']);
        self::assertArrayHasKey('alerts', $update);
        self::assertNull($update['alerts']);
        self::assertSame('Room 12', $update['locations']['office']['name']);
        self::assertArrayNotHasKey('virtualLocations', $update);
    }

    public function testClearingOverridesPreservesTheRuleAndAllowsBindingANewOverride(): void
    {
        $event = new EventParameters();
        $event->recurrenceRule()->interval(2);
        $override = (new EventMutationParameters())->label('Moved');
        $event->recurrenceMutations(null)->recurrenceMutations(new DateTimeImmutable('2026-03-02T10:00:00'), $override);
        $event->bind($data);

        self::assertSame(2, $data->recurrenceRule->interval);
        self::assertSame('Moved', $data->recurrenceOverrides->{'2026-03-02T10:00:00'}->title);
    }
}
