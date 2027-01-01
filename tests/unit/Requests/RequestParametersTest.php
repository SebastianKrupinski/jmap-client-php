<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2027 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests;

use JmapClient\Requests\Blob\BlobParameters;
use JmapClient\Requests\Calendar\EventParameters;
use JmapClient\Requests\Calendar\EventRecurrenceRuleParameters;
use JmapClient\Requests\Calendar\EventSet;
use JmapClient\Requests\Contacts\ContactDirectoryParameters;
use JmapClient\Requests\Contacts\ContactEmailParameters;
use JmapClient\Requests\Contacts\ContactLinkParameters;
use JmapClient\Requests\Contacts\ContactMediaParameters;
use JmapClient\Requests\Files\NodeParameters;
use JmapClient\Requests\Mail\MailMdnParameters;
use JmapClient\Requests\Mail\MailSubmissionParameters;
use JmapClient\Requests\RequestBundle;
use JmapClient\Requests\Sieve\ScriptParameters;
use JmapClient\Requests\Tasks\TaskParameters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TypeError;

class RequestParametersTest extends TestCase
{
    public function testUpdateSendsExplicitNullsAndOmitsUntouchedProperties(): void
    {
        $request = new EventSet('a1');
        $request->update('e1')
            ->label('Old title')
            ->label(null)
            ->descriptionContents(null)
            ->color(null)
            ->organizer(null);

        $data = json_decode((new RequestBundle($request))->jsonEncode(), true, 512, JSON_THROW_ON_ERROR);
        $event = $data['methodCalls'][0][1]['update']['e1'];

        foreach (['title', 'description', 'color', 'organizerCalendarAddress'] as $property) {
            self::assertArrayHasKey($property, $event);
            self::assertNull($event[$property]);
        }
        self::assertArrayNotHasKey('start', $event);
    }

    public function testLaterValuesReplaceNulls(): void
    {
        (new EventParameters())
            ->label(null)->label('New title')
            ->priority(null)->priority(0)
            ->timeless(null)->timeless(false)
            ->bind($event);

        self::assertSame('New title', $event->title);
        self::assertSame(0, $event->priority);
        self::assertFalse($event->showWithoutTime);
    }

    public function testPatchPreservesNullsAfterValueConversion(): void
    {
        $event = (new EventParameters())->created(null)->duration(null)->privacy(null);
        $event->participants('p1')->name(null);
        $event->patch()->bind($patch);

        foreach (['created', 'duration', 'privacy', 'participants/p1/name'] as $path) {
            self::assertObjectHasProperty($path, $patch);
            self::assertNull($patch->$path);
        }
    }

    public function testTaskDatesAndProgressCanBeCleared(): void
    {
        (new TaskParameters())->due(null)->progress(null)->percentComplete(null)->bind($task);

        foreach (['due', 'progress', 'percentComplete'] as $property) {
            self::assertObjectHasProperty($property, $task);
            self::assertNull($task->$property);
        }
    }

    public function testBlobUploadAllowsNullMediaType(): void
    {
        (new BlobParameters())->type(null)->bind($blob);

        self::assertSame(['type' => null], (array) $blob);
    }

    public function testContactLinkKindCanBeCleared(): void
    {
        (new ContactLinkParameters())->kind(null)->bind($link);

        self::assertObjectHasProperty('kind', $link);
        self::assertNull($link->kind);
    }

    public static function requiredProperties(): iterable
    {
        yield 'event start' => [EventParameters::class, 'starts'];
        yield 'event UID' => [EventParameters::class, 'uid'];
        yield 'event type' => [EventParameters::class, 'type'];
        yield 'event timestamp' => [EventParameters::class, 'updated'];
        yield 'recurrence frequency' => [EventRecurrenceRuleParameters::class, 'frequency'];
        yield 'contact email' => [ContactEmailParameters::class, 'address'];
        yield 'directory kind' => [ContactDirectoryParameters::class, 'kind'];
        yield 'media kind' => [ContactMediaParameters::class, 'kind'];
        yield 'file blob' => [NodeParameters::class, 'blob'];
        yield 'script blob' => [ScriptParameters::class, 'blob'];
        yield 'submission identity' => [MailSubmissionParameters::class, 'identity'];
        yield 'submission email' => [MailSubmissionParameters::class, 'message'];
        yield 'receipt email' => [MailMdnParameters::class, 'message'];
    }

    #[DataProvider('requiredProperties')]
    public function testRequiredPropertiesRejectNull(string $class, string $setter): void
    {
        $parameters = new $class();

        $this->expectException(TypeError::class);
        $parameters->$setter(null);
    }
}
