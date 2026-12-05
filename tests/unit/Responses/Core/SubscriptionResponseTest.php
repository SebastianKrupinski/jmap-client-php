<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses\Core;

use JmapClient\Responses\Core\SubscriptionGet;
use JmapClient\Responses\Core\SubscriptionParameters;
use JmapClient\Responses\ResponseBundle;
use PHPUnit\Framework\TestCase;

class SubscriptionResponseTest extends TestCase
{
    public function testGetDeserializesSubscriptionObject(): void
    {
        $bundle = new ResponseBundle([
            'methodResponses' => [[
                'PushSubscription/get',
                [
                    'list' => [[
                        'id' => 'sub-1',
                        'deviceClientId' => 'device-1',
                        'expires' => '2026-12-31T12:00:00Z',
                        'types' => ['Email', 'Mailbox'],
                    ]],
                    'notFound' => [],
                ],
                'get-1',
            ]],
            'sessionState' => 'session-1',
        ]);

        $response = $bundle->first();
        $subscription = $response->object(0);

        $this->assertInstanceOf(SubscriptionGet::class, $response);
        $this->assertInstanceOf(SubscriptionParameters::class, $subscription);
        $this->assertSame('sub-1', $subscription->id());
        $this->assertSame('device-1', $subscription->device());
        $this->assertSame('2026-12-31T12:00:00+00:00', $subscription->expiration()?->format(DATE_ATOM));
        $this->assertSame(['Email', 'Mailbox'], $subscription->types());
        $this->assertNull($subscription->keys());
    }

    public function testTypesIsNullWhenAllTypesArePushed(): void
    {
        $subscription = new SubscriptionParameters(['id' => 'sub-1', 'types' => null]);

        $this->assertNull($subscription->types());
    }

    public function testKeysReturnsTheKeyPair(): void
    {
        $subscription = new SubscriptionParameters([
            'keys' => ['p256dh' => 'public-key', 'auth' => 'secret'],
        ]);

        $this->assertSame(['p256dh' => 'public-key', 'auth' => 'secret'], $subscription->keys());
    }

    public function testKeysIsNullWhenMalformed(): void
    {
        $subscription = new SubscriptionParameters(['keys' => 'not-an-object']);

        $this->assertNull($subscription->keys());
    }
}
