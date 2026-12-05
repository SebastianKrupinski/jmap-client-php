<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Requests\Core;

use DateTimeImmutable;
use DateTimeZone;
use JmapClient\Enums\Core\DataType;
use JmapClient\Requests\Core\SubscriptionGet;
use JmapClient\Requests\Core\SubscriptionSet;
use JmapClient\Requests\RequestBundle;
use PHPUnit\Framework\TestCase;

class SubscriptionRequestTest extends TestCase
{
    public function testGetWithoutArgumentsEncodesAnEmptyObjectWithoutAccountId(): void
    {
        $request = new SubscriptionGet(null, 'get-1');

        $this->assertSame(
            '{"using":["urn:ietf:params:jmap:core"],"methodCalls":[["PushSubscription/get",{},"get-1"]]}',
            (new RequestBundle($request))->jsonEncode()
        );
    }

    public function testClearingTheAccountRemovesAccountId(): void
    {
        $request = new SubscriptionGet('account-1', 'get-1');
        $request->setAccount(null);
        $request->target('sub-1');

        $this->assertSame(
            ['PushSubscription/get', ['ids' => ['sub-1']], 'get-1'],
            json_decode($request->jsonEncode(), true, 512, JSON_THROW_ON_ERROR)
        );
    }

    public function testCreateEncodesSubscriptionWithTypesAndKeys(): void
    {
        $request = new SubscriptionSet(null, 'set-1');
        $request->create('new-1')
            ->device('device-1')
            ->url('https://example.com/push/token')
            ->expiration(new DateTimeImmutable('2026-12-31 12:00:00', new DateTimeZone('UTC')))
            ->types(DataType::EmailDelivery, 'Mailbox', 'urn:example:Custom')
            ->keys('public-key', 'secret');

        $this->assertSame([
            'PushSubscription/set',
            [
                'create' => [
                    'new-1' => [
                        'deviceClientId' => 'device-1',
                        'url' => 'https://example.com/push/token',
                        'expires' => '2026-12-31T12:00:00Z',
                        'types' => ['EmailDelivery', 'Mailbox', 'urn:example:Custom'],
                        'keys' => ['p256dh' => 'public-key', 'auth' => 'secret'],
                    ],
                ],
            ],
            'set-1',
        ], json_decode($request->jsonEncode(), true, 512, JSON_THROW_ON_ERROR));
    }

    public function testUpdateAndDeleteEncodeVerificationAndDestroy(): void
    {
        $request = new SubscriptionSet(null, 'set-1');
        $request->update('sub-1')->verification('code-1');
        $request->delete('sub-2');

        $this->assertSame([
            'PushSubscription/set',
            [
                'update' => ['sub-1' => ['verificationCode' => 'code-1']],
                'destroy' => ['sub-2'],
            ],
            'set-1',
        ], json_decode($request->jsonEncode(), true, 512, JSON_THROW_ON_ERROR));
    }
}
