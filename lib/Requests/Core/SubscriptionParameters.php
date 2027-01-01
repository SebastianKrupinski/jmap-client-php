<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests\Core;

use DateTimeInterface;
use JmapClient\Enums\Core\DataType;
use JmapClient\Requests\RequestDate;
use JmapClient\Requests\RequestParameters;

class SubscriptionParameters extends RequestParameters
{
    public function id(string $value): static
    {
        $this->parameter('id', $value);
        return $this;
    }

    public function device(string $value): static
    {
        $this->parameter('deviceClientId', $value);
        return $this;
    }

    public function url(string $value): static
    {
        $this->parameter('url', $value);
        return $this;
    }

    public function expiration(DateTimeInterface|null $value = null): static
    {
        $this->parameter('expires', $value === null ? null : RequestDate::utc($value));
        return $this;
    }

    public function verification(string|null $value = null): static
    {
        $this->parameter('verificationCode', $value);
        return $this;
    }

    /**
     * @param string $p256dh P-256 ECDH public key, URL-safe base64 encoded
     * @param string $auth authentication secret, URL-safe base64 encoded
     */
    public function keys(string $p256dh, string $auth): static
    {
        $this->parameter('keys', (object)['p256dh' => $p256dh, 'auth' => $auth]);
        return $this;
    }

    /**
     * @param DataType|string ...$value data types to push changes for
     */
    public function types(DataType|string ...$value): static
    {
        $types = [];
        foreach ($value as $type) {
            $types[] = $type instanceof DataType ? $type->value : $type;
        }
        return $this->parameter('types', $types === [] ? null : $types);
    }
}
