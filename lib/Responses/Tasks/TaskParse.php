<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Responses\Tasks;

use JmapClient\Responses\Response;

/**
 * Task/parse response, each blob can hold several tasks
 */
class TaskParse extends Response
{
    public function __construct(array $response = [])
    {
        parent::__construct($response);

        foreach ($this->_response[self::RESPONSE_OBJECT]['parsed'] ?? [] as $blob => $tasks) {
            $this->_response[self::RESPONSE_OBJECT]['parsed'][$blob] = array_map(static fn ($task) => new TaskParameters((array)$task), (array)$tasks);
        }
    }

    /**
     * @return array<string,list<TaskParameters>> tasks keyed by the blob id they were parsed from
     */
    public function objects(): array
    {
        $collection = [];
        foreach ($this->_response[self::RESPONSE_OBJECT]['parsed'] ?? [] as $blob => $tasks) {
            $collection[(string)$blob] = $tasks;
        }
        return $collection;
    }

    /**
     * @return list<TaskParameters>|null tasks parsed from the blob, null if it was not parsed
     */
    public function object(string $blob): array|null
    {
        return $this->_response[self::RESPONSE_OBJECT]['parsed'][$blob] ?? null;
    }

    /**
     * @return list<string> blob ids that were not found
     */
    public function notFound(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['notFound'] ?? [];
    }

    /**
     * @return list<string> blob ids that could not be parsed as tasks
     */
    public function notParsable(): array
    {
        return $this->_response[self::RESPONSE_OBJECT]['notParsable'] ?? [];
    }
}
