<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2027 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests;

use DateTimeImmutable;
use JmapClient\Enums\Calendar\EventFrequency;
use JmapClient\Requests\Calendar\EventParameters;
use JmapClient\Requests\Calendar\EventRecurrenceRuleParameters;
use JmapClient\Requests\Calendar\EventSet;
use JmapClient\Requests\Contacts\ContactAddressParameters;
use JmapClient\Requests\Contacts\ContactAnniversaryParameters;
use JmapClient\Requests\Contacts\ContactNameParameters;
use JmapClient\Requests\Contacts\ContactNoteParameters;
use JmapClient\Requests\Contacts\ContactOrganizationParameters;
use JmapClient\Requests\Contacts\ContactParameters;
use JmapClient\Requests\RequestBundle;
use JmapClient\Requests\Tasks\TaskParameters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StructuredParametersTest extends TestCase
{
    public static function objects(): iterable
    {
        yield [EventParameters::class, 'recurrenceRule'];
        yield [TaskParameters::class, 'recurrenceRule'];
        yield [ContactParameters::class, 'name'];
        yield [ContactParameters::class, 'speakToAs'];
        yield [ContactAnniversaryParameters::class, 'place'];
        yield [ContactNoteParameters::class, 'author'];
    }

    #[DataProvider('objects')]
    public function testClearAndRebuildObject(string $class, string $method): void
    {
        $parent = new $class();
        $parent->$method(true)->bind($original);
        $parent->$method(true)->bind($existing);
        self::assertSame($original, $existing);

        self::assertSame($parent, $parent->$method());
        $parent->patch()->bind($patch);
        self::assertObjectHasProperty($method, $patch);
        self::assertNull($patch->$method);

        $parent->$method(true)->bind($replacement);
        $parent->bind($data);
        self::assertNotSame($original, $replacement);
        self::assertSame($replacement, $data->$method);
    }

    public static function lists(): iterable
    {
        yield [EventRecurrenceRuleParameters::class, 'byDayOfWeek', 'byDay'];
        yield [ContactNameParameters::class, 'components', 'components'];
        yield [ContactAddressParameters::class, 'components', 'components'];
        yield [ContactOrganizationParameters::class, 'units', 'units'];
    }

    #[DataProvider('lists')]
    public function testClearAndRebuildList(string $class, string $method, string $property): void
    {
        $parent = new $class();
        $parent->$method(true)->bind($first);
        $parent->$method(true)->bind($second);
        $parent->$method(0)->bind($zero);
        self::assertSame($first, $zero);
        $parent->$method(1)->bind($existing);
        $parent->bind($data);
        self::assertSame([$first, $second], $data->$property);
        self::assertSame($second, $existing);

        self::assertSame($parent, $parent->$method());
        self::assertObjectHasProperty($property, $data);
        self::assertNull($data->$property);

        $parent->$method(true)->bind($replacement);
        self::assertSame([$replacement], $data->$property);
    }

    public function testClearingRuleSendsNullAndPreservesOverrides(): void
    {
        $request = new EventSet('a1');
        $event = $request->update('e1');
        $event->recurrenceMutations(new DateTimeImmutable('2026-03-02T10:00:00'))->label('Extra meeting');
        $event->recurrenceRule()->label('Meeting');

        $data = json_decode((new RequestBundle($request))->jsonEncode(), true, 512, JSON_THROW_ON_ERROR);
        $update = $data['methodCalls'][0][1]['update']['e1'];
        self::assertArrayHasKey('recurrenceRule', $update);
        self::assertNull($update['recurrenceRule']);
        self::assertSame('Meeting', $update['title']);
        self::assertSame('Extra meeting', $update['recurrenceOverrides']['2026-03-02T10:00:00']['title']);
    }

    public function testWeekdayPatchPreservesRuleFrequency(): void
    {
        $event = new EventParameters();
        $event->recurrenceRule(true)->frequency(EventFrequency::Weekly)->byDayOfWeek();
        $event->patch()->bind($patch);

        self::assertObjectHasProperty('recurrenceRule/byDay', $patch);
        self::assertNull($patch->{'recurrenceRule/byDay'});
        self::assertSame('weekly', $patch->{'recurrenceRule/frequency'});
    }
}
