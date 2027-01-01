<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Calendar;

use DateInterval;
use DateTimeImmutable;
use DateTimeInterface;
use JmapClient\Enums\Calendar\EventAvailability;
use JmapClient\Enums\Calendar\EventPrivacy;
use JmapClient\Responses\ResponseDate;
use JmapClient\Responses\ResponseParameters;

class EventCommonParameters extends ResponseParameters
{
    /* Metadata Properties */

    public function sequence(): int
    {
        return (int)$this->parameter('sequence');
    }

    public function relation(): string|null
    {
        return $this->parameter('relatedTo');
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
    public function ends(?string $timeZone = null): DateTimeInterface|null
    {
        $starts = $this->starts($timeZone);
        $duration = $this->duration();

        if ($starts && $duration) {
            return $starts->add($duration);
        }

        return null;
    }

    public function duration(): DateInterval|null
    {
        return ResponseDate::duration($this->parameter('duration'));
    }

    public function timezone(): string|null
    {
        return $this->parameter('timeZone');
    }

    public function timeless(): bool
    {
        return (bool)$this->parameter('showWithoutTime');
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

    public function availability(): EventAvailability|string|null
    {
        $value = $this->parameter('freeBusyStatus');
        return is_string($value) ? (EventAvailability::tryFrom($value) ?? $value) : null;
    }

    public function replies(): array
    {
        return $this->parameter('replyTo') ?? [];
    }

    public function sender(): string|null
    {
        return $this->parameter('sentBy');
    }

    public function participants(): array
    {
        $collection = $this->parameter('participants') ?? [];
        foreach ($collection as $key => $data) {
            $collection[$key] = new EventParticipantParameters($data);
        }

        return $collection;
    }

    /* What Properties */

    public function label(): string
    {
        return (string)$this->parameter('title');
    }

    public function descriptionContents(): string
    {
        return (string)$this->parameter('description');
    }

    public function descriptionType(): string
    {
        return $this->parameter('descriptionContentType') ?? 'text/plain';
    }

    /* Where Properties */

    public function physicalLocations(): array
    {
        $collection = $this->parameter('locations') ?? [];
        foreach ($collection as $key => $data) {
            $collection[$key] = new EventPhysicalLocationParameters($data);
        }

        return $collection;
    }

    public function virtualLocations(): array
    {
        $collection = $this->parameter('virtualLocations') ?? [];
        foreach ($collection as $key => $data) {
            $collection[$key] = new EventVirtualLocationParameters($data);
        }

        return $collection;
    }

    public function links(): array
    {
        $collection = $this->parameter('links') ?? [];
        return $collection;
    }

    /* Localization Properties */

    public function locale(): string|null
    {
        return $this->parameter('locale');
    }

    public function localizations(): array
    {
        return $this->parameter('localizations') ?? [];
    }

    /* Categorization Properties */

    public function color(): string|null
    {
        return $this->parameter('color');
    }

    public function categories(): array
    {
        return $this->parameter('categories') ?? [];
    }

    public function tags(): array
    {
        return $this->parameter('keywords') ?? [];
    }

    /* Notification Properties */

    public function notifications(): array
    {
        $collection = $this->parameter('alerts') ?? [];
        foreach ($collection as $key => $data) {
            $collection[$key] = new EventNotificationParameters($data);
        }

        return $collection;
    }
}
