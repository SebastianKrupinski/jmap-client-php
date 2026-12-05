<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Core;

use DateTimeImmutable;
use JmapClient\Responses\ResponseDate;
use JmapClient\Responses\ResponseParameters;

class SubscriptionParameters extends ResponseParameters
{
    public function id(): string|null
    {
        return $this->parameter('id');
    }

    public function device(): string|null
    {
        return $this->parameter('deviceClientId');
    }

    public function url(): string|null
    {
        return $this->parameter('url');
    }

    public function expiration(): DateTimeImmutable|null
    {
        return ResponseDate::utc($this->parameter('expires'));
    }

    public function verification(): string|null
    {
        return $this->parameter('verificationCode');
    }

    /**
     * @return array{p256dh: string, auth: string}|null
     */
    public function keys(): array|null
    {
        $keys = $this->parameter('keys');
        if (!is_array($keys) || !is_string($keys['p256dh'] ?? null) || !is_string($keys['auth'] ?? null)) {
            return null;
        }
        return ['p256dh' => $keys['p256dh'], 'auth' => $keys['auth']];
    }

    /**
     * @return array<int, string>|null data type names changes are pushed for, null for all types
     */
    public function types(): array|null
    {
        return $this->parameter('types');
    }
}
