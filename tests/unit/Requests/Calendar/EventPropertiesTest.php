<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Calendar;

use JmapClient\Requests\Calendar\EventParameters;
use PHPUnit\Framework\TestCase;

class EventPropertiesTest extends TestCase
{
    public function testEmptySets(): void
    {
        $event = new EventParameters();
        $event->tags()->categories();
        $event->physicalLocations('l1')->attributes();
        $event->virtualLocations('v1')->attributes();
        $event->bind($parameters);

        $this->assertObjectHasProperty('keywords', $parameters);
        $this->assertNull($parameters->keywords);
        $this->assertObjectHasProperty('categories', $parameters);
        $this->assertNull($parameters->categories);
        $this->assertObjectHasProperty('locationTypes', $parameters->locations->l1);
        $this->assertNull($parameters->locations->l1->locationTypes);
        $this->assertObjectHasProperty('features', $parameters->virtualLocations->v1);
        $this->assertNull($parameters->virtualLocations->v1->features);
    }
}
