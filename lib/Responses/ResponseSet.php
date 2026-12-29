<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses;

use JmapClient\Exceptions\ExceptionFactory;
use JmapClient\Exceptions\ObjectException;

class ResponseSet extends Response
{
    public function stateOld(): string
    {
        return $this->_response[self::RESPONSE_OBJECT]['oldState'] ?? '';
    }

    public function stateNew(): string
    {
        return $this->_response[self::RESPONSE_OBJECT]['newState'] ?? '';
    }

    public function createSuccesses(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['created'] ?? [];
    }

    public function createSuccess(string $id): ?array
    {
        return $this->_response[self::RESPONSE_OBJECT]['created'][$id] ?? null;
    }

    public function updateSuccesses(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['updated'] ?? [];
    }

    public function updateSuccess(string $id): ?array
    {
        if (isset($this->_response[self::RESPONSE_OBJECT]['updated'])) {
            if (!array_key_exists($id, $this->_response[self::RESPONSE_OBJECT]['updated'])) {
                return null;
            }
            // servers may return null, an empty object or only the changed server-set properties
            return ['id' => $id] + (array) ($this->_response[self::RESPONSE_OBJECT]['updated'][$id] ?? []);
        }
        return null;
    }

    public function deleteSuccesses(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['destroyed'] ?? [];
    }

    public function deleteSuccess(string $id): ?array
    {
        if (isset($this->_response[self::RESPONSE_OBJECT]['destroyed'])) {
            return in_array($id, $this->_response[self::RESPONSE_OBJECT]['destroyed']) ? ['id' => $id] : null;
        }
        return null;
    }

    public function failures(): bool
    {
        return !empty($this->_response[self::RESPONSE_OBJECT]['notCreated']) ||
               !empty($this->_response[self::RESPONSE_OBJECT]['notUpdated']) ||
               !empty($this->_response[self::RESPONSE_OBJECT]['notDestroyed']);
    }

    /**
     * @return array<ObjectException> errors keyed by creation id, not thrown
     */
    public function createFailures(): array
    {
        return array_map(ExceptionFactory::fromObjectError(...), $this->_response[self::RESPONSE_OBJECT]['notCreated'] ?? []);
    }

    public function createFailure(string $id): ?ObjectException
    {
        $error = $this->_response[self::RESPONSE_OBJECT]['notCreated'][$id] ?? null;
        return $error !== null ? ExceptionFactory::fromObjectError($error) : null;
    }

    /**
     * @return array<ObjectException> errors keyed by id, not thrown
     */
    public function updateFailures(): array
    {
        return array_map(ExceptionFactory::fromObjectError(...), $this->_response[self::RESPONSE_OBJECT]['notUpdated'] ?? []);
    }

    public function updateFailure(string $id): ?ObjectException
    {
        $error = $this->_response[self::RESPONSE_OBJECT]['notUpdated'][$id] ?? null;
        return $error !== null ? ExceptionFactory::fromObjectError($error) : null;
    }

    /**
     * @return array<ObjectException> errors keyed by id, not thrown
     */
    public function deleteFailures(): array
    {
        return array_map(ExceptionFactory::fromObjectError(...), $this->_response[self::RESPONSE_OBJECT]['notDestroyed'] ?? []);
    }

    public function deleteFailure(string $id): ?ObjectException
    {
        $error = $this->_response[self::RESPONSE_OBJECT]['notDestroyed'][$id] ?? null;
        return $error !== null ? ExceptionFactory::fromObjectError($error) : null;
    }
}
