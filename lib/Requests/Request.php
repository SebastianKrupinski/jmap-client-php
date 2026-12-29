<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2024 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Requests;

class Request implements \JsonSerializable
{
    public const REQUEST_OPERATION = 0;
    public const REQUEST_COMMAND = 1;
    public const REQUEST_IDENTIFIER = 2;

    protected string $_space;
    /** @var list<string> further namespaces the method needs */
    protected array $_spaceRequired = [];
    protected string $_class;
    protected string $_method;
    protected ?string $_account = null;
    protected string $_identifier;
    protected string $_operation;
    protected array $_command;
    protected array $_request = ['/', [], ''];

    public function __construct(?string $account = null, ?string $identifier = null, ?string $space = null, ?string $class = null, ?string $method = null)
    {
        if ($account !== null) {
            $this->_account = $account;
        }
        if ($identifier !== null) {
            $this->_identifier = $identifier;
        }
        if ($space !== null) {
            $this->_space = $space;
        }
        if ($class !== null) {
            $this->_class = $class;
        }
        if ($method !== null) {
            $this->_method = $method;
        }
        if (!isset($this->_identifier)) {
            $this->_identifier = uniqid();
        }
        if (!isset($this->_space)) {
            $this->_space = 'core';
        }
        if (!isset($this->_class)) {
            $this->_class = 'Core';
        }
        if (!isset($this->_method)) {
            $this->_method = 'echo';
        }
        $this->_request[self::REQUEST_OPERATION] = $this->_class . '/' . $this->_method;
        $this->_request[self::REQUEST_COMMAND] = $this->_account !== null ? ['accountId' => $this->_account] : [];
        $this->_request[self::REQUEST_IDENTIFIER] = $this->_identifier;

        $this->_command = & $this->_request[self::REQUEST_COMMAND];
    }

    /**
     * Copies the command so the clone can be modified independently, and assigns the clone a new identifier
     */
    public function __clone()
    {
        $this->_request = self::copy($this->_request);
        $this->_command = & $this->_request[self::REQUEST_COMMAND];
        $this->setIdentifier(uniqid());
    }

    /**
     * Deep copies arrays and stdClass objects, breaking any references held by filter, sort or parameter objects
     */
    private static function copy(mixed $value): mixed
    {
        if (is_array($value)) {
            $copy = [];
            foreach ($value as $key => $entry) {
                $copy[$key] = self::copy($entry);
            }
            return $copy;
        }
        if ($value instanceof \stdClass) {
            $copy = new \stdClass();
            foreach (get_object_vars($value) as $key => $entry) {
                $copy->$key = self::copy($entry);
            }
            return $copy;
        }
        if (is_object($value)) {
            return clone $value;
        }

        return $value;
    }

    public function jsonSerialize(): array
    {
        if ($this->_command === []) {
            return [
                self::REQUEST_OPERATION => $this->_request[self::REQUEST_OPERATION],
                self::REQUEST_COMMAND => new \stdClass(),
                self::REQUEST_IDENTIFIER => $this->_request[self::REQUEST_IDENTIFIER],
            ];
        }
        return $this->_request;
    }

    public function jsonEncode(int $flags = 0): string
    {
        return json_encode($this->jsonSerialize(), JSON_UNESCAPED_SLASHES | $flags);
    }

    public function getIdentifier(): string
    {
        return $this->_identifier;
    }

    public function setIdentifier(string $identifier): void
    {
        $this->_identifier = $identifier;
        $this->_request[self::REQUEST_IDENTIFIER] = $identifier;
    }

    public function getAccount(): ?string
    {
        return $this->_account;
    }

    public function setAccount(?string $account): void
    {
        $this->_account = $account;
        if ($account !== null) {
            $this->_command['accountId'] = $account;
        } else {
            unset($this->_command['accountId']);
        }
    }

    public function getNamespace(): string
    {
        return $this->_space;
    }

    /**
     * @return list<string> every namespace the request needs
     */
    public function getNamespaces(): array
    {
        return [$this->getNamespace(), ...$this->_spaceRequired];
    }

    public function setNamespace(string $space): void
    {
        $this->_space = $space;
    }

    public function getClass(): string
    {
        return $this->_class;
    }

    public function setClass(string $class): void
    {
        $this->_class = $class;
        $this->_request[self::REQUEST_OPERATION] = $class . '/' . $this->_method;
    }

    public function getMethod(): string
    {
        return $this->_method;
    }

    public function setMethod(string $method): void
    {
        $this->_method = $method;
        $this->_request[self::REQUEST_OPERATION] = $this->_class . '/' . $method;
    }
}
