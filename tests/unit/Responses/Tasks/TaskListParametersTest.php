<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Tasks;

use JmapClient\Responses\Calendar\EventNotificationParameters;
use JmapClient\Responses\Tasks\TaskListParameters;
use JmapClient\Responses\Tasks\TaskListPermissions;
use PHPUnit\Framework\TestCase;

class TaskListParametersTest extends TestCase
{
    public function testProperties(): void
    {
        $list = new TaskListParameters(json_decode(<<<'JSON'
            {
                "id": "l1",
                "name": "Errands",
                "description": "Things to do",
                "color": "#ff0000",
                "sortOrder": 2,
                "isSubscribed": true,
                "isVisible": false,
                "isDefault": true,
                "timeZone": "Europe/Berlin",
                "myRights": {"mayReadItems": true, "mayWrite": false, "mayUpdatePrivate": true, "mayShare": false, "mayDelete": false},
                "shareWith": {"p1": {"mayReadItems": true, "mayWrite": true, "mayUpdatePrivate": true, "mayShare": true, "mayDelete": false}},
                "defaultAlertsWithTime": {"d1": {"@type": "Alert", "action": "display", "trigger": {"@type": "OffsetTrigger", "offset": "-PT10M"}}},
                "defaultAlertsWithoutTime": {}
            }
            JSON, true));

        $this->assertSame('l1', $list->id());
        $this->assertSame('Errands', $list->label());
        $this->assertSame('Things to do', $list->description());
        $this->assertSame('#ff0000', $list->color());
        $this->assertSame(2, $list->priority());
        $this->assertTrue($list->subscribed());
        $this->assertFalse($list->visible());
        $this->assertTrue($list->default());
        $this->assertSame('Europe/Berlin', $list->timezone());

        $rights = $list->rights();
        $this->assertInstanceOf(TaskListPermissions::class, $rights);
        $this->assertTrue($rights->read());
        $this->assertFalse($rights->write());
        $this->assertTrue($rights->writePrivate());
        $this->assertFalse($rights->share());
        $this->assertFalse($rights->delete());

        $sharees = $list->sharees();
        $this->assertSame(['p1'], array_keys($sharees));
        $this->assertTrue($sharees['p1']->share());

        $alerts = $list->defaultAlertsWithTime();
        $this->assertInstanceOf(EventNotificationParameters::class, $alerts['d1']);
        $this->assertSame('-PT10M', $alerts['d1']->parametersRaw()['trigger']['offset']);
        $this->assertSame([], $list->defaultAlertsWithoutTime());
    }

    public function testMissingProperties(): void
    {
        $list = new TaskListParameters([]);

        $this->assertNull($list->rights());
        $this->assertNull($list->sharees());
        $this->assertNull($list->defaultAlertsWithTime());
        $this->assertNull($list->defaultAlertsWithoutTime());
    }
}
