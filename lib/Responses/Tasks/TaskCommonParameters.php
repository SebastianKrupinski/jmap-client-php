<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use DateInterval;
use DateTimeImmutable;
use JmapClient\Enums\Calendar\EventPrivacy;
use JmapClient\Enums\Tasks\TaskProgress;
use JmapClient\Responses\Calendar\EventNotificationParameters;
use JmapClient\Responses\Calendar\EventPhysicalLocationParameters;
use JmapClient\Responses\Calendar\EventVirtualLocationParameters;
use JmapClient\Responses\ResponseDate;
use JmapClient\Responses\ResponseParameters;

/**
 * JSCalendar Task properties shared by a task and its recurrence overrides
 */
class TaskCommonParameters extends ResponseParameters
{
    /* Metadata Properties */

    public function sequence(): int|null
    {
        $value = $this->parameter('sequence');
        return is_int($value) ? $value : null;
    }

    /**
     * @return array<string,list<string>> relation types keyed by the uid of the related object
     */
    public function relation(): array
    {
        $collection = [];
        foreach ((array)($this->parameter('relatedTo') ?? []) as $uid => $data) {
            $collection[(string)$uid] = array_map('strval', array_keys(array_filter((array)($data['relation'] ?? []))));
        }
        return $collection;
    }

    /* Scheduling Properties */

    /**
     * @param string|null $timeZone time zone to read the date in when this object has none of its own, as an override of a recurrence
     */
    public function starts(?string $timeZone = null): DateTimeImmutable|null
    {
        return ResponseDate::local($this->parameter('start'), $this->parameter('timeZone') ?? $timeZone);
    }

    /**
     * @param string|null $timeZone time zone to read the date in when this object has none of its own, as an override of a recurrence
     */
    public function due(?string $timeZone = null): DateTimeImmutable|null
    {
        return ResponseDate::local($this->parameter('due'), $this->parameter('timeZone') ?? $timeZone);
    }

    public function estimatedDuration(): DateInterval|null
    {
        return self::duration($this->parameter('estimatedDuration'));
    }

    public function timezone(): string|null
    {
        return $this->parameter('timeZone');
    }

    public function timeless(): bool
    {
        return $this->parameter('showWithoutTime') === true;
    }

    public function percentComplete(): int|null
    {
        $value = $this->parameter('percentComplete');
        return is_int($value) ? $value : null;
    }

    /**
     * @return TaskProgress|string|null a progress this library does not know is returned as a string
     */
    public function progress(): TaskProgress|string|null
    {
        $value = $this->parameter('progress');
        return is_string($value) ? (TaskProgress::tryFrom($value) ?? $value) : null;
    }

    public function progressUpdated(): DateTimeImmutable|null
    {
        return ResponseDate::utc($this->parameter('progressUpdated'));
    }

    public function priority(): int|null
    {
        return $this->parameter('priority') !== null ? (int)$this->parameter('priority') : null;
    }

    public function privacy(): EventPrivacy|string|null
    {
        $value = $this->parameter('privacy');
        return is_string($value) ? (EventPrivacy::tryFrom($value) ?? $value) : null;
    }

    /**
     * @return array<string,TaskParticipantParameters>
     */
    public function participants(): array
    {
        return $this->map('participants', TaskParticipantParameters::class);
    }

    /* What Properties */

    public function label(): string|null
    {
        return $this->parameter('title');
    }

    public function descriptionContents(): string|null
    {
        return $this->parameter('description');
    }

    public function descriptionType(): string
    {
        return $this->parameter('descriptionContentType') ?? 'text/plain';
    }

    /* Where Properties */

    /**
     * @return array<string,EventPhysicalLocationParameters>
     */
    public function physicalLocations(): array
    {
        return $this->map('locations', EventPhysicalLocationParameters::class);
    }

    /**
     * @return array<string,EventVirtualLocationParameters>
     */
    public function virtualLocations(): array
    {
        return $this->map('virtualLocations', EventVirtualLocationParameters::class);
    }

    /**
     * @return array<string,TaskLinkParameters>
     */
    public function links(): array
    {
        return $this->map('links', TaskLinkParameters::class);
    }

    /* Localization Properties */

    public function locale(): string|null
    {
        return $this->parameter('locale');
    }

    /* Categorization Properties */

    public function color(): string|null
    {
        return $this->parameter('color');
    }

    /**
     * @return list<string>
     */
    public function categories(): array
    {
        return $this->parameterKeys('categories') ?? [];
    }

    /**
     * @return list<string>
     */
    public function tags(): array
    {
        return $this->parameterKeys('keywords') ?? [];
    }

    /* Notification Properties */

    /**
     * @return array<string,EventNotificationParameters>
     */
    public function notifications(): array
    {
        return $this->map('alerts', EventNotificationParameters::class);
    }

    /**
     * Wrap each entry of a map parameter in a parameters class, keyed by string ids
     *
     * @template T
     * @param class-string<T> $class
     * @return array<string,T>
     */
    protected function map(string $name, string $class): array
    {
        $collection = [];
        foreach ((array)($this->parameter($name) ?? []) as $key => $data) {
            $collection[(string)$key] = new $class((array)$data);
        }
        return $collection;
    }

    /**
     * Parse a JSCalendar Duration, null when missing or invalid
     */
    protected static function duration(mixed $value): DateInterval|null
    {
        return ResponseDate::duration($value);
    }
}
