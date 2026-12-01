<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Thrown when a request completes but the server responds with an error status code (>= 400)
 *
 * When the server rejects the request as a whole it describes why in a problem details object
 * (RFC 8620 section 3.6.1, RFC 7807), available from getProblem().
 */
class RequestException extends \RuntimeException
{
    // request level errors (RFC 8620 section 3.6.1)

    /**
     * The client included a capability in the "using" property of the request that the server does not support
     */
    public const UNKNOWN_CAPABILITY = 'urn:ietf:params:jmap:error:unknownCapability';

    /**
     * The content type of the request was not application/json or the request did not parse as I-JSON
     */
    public const NOT_JSON = 'urn:ietf:params:jmap:error:notJSON';

    /**
     * The request parsed as JSON but did not match the type signature of the Request object
     */
    public const NOT_REQUEST = 'urn:ietf:params:jmap:error:notRequest';

    /**
     * The request was not processed as it would have exceeded one of the request limits defined on the capability object
     */
    public const LIMIT = 'urn:ietf:params:jmap:error:limit';

    /**
     * @param array<string, mixed> $problem problem details object, empty when the server sent none
     */
    public function __construct(
        private RequestInterface $request,
        private ResponseInterface $response,
        ?\Throwable $previous = null,
        private array $problem = [],
    ) {
        $message = sprintf(
            'Request to %s failed with status %d %s',
            (string)$request->getUri(),
            $response->getStatusCode(),
            $response->getReasonPhrase(),
        );
        $detail = $problem['detail'] ?? $problem['title'] ?? null;
        if (is_string($detail) && $detail !== '') {
            $message .= ': ' . $detail;
        }
        parent::__construct($message, $response->getStatusCode(), $previous);
    }

    public function getRequest(): RequestInterface
    {
        return $this->request;
    }

    public function getResponse(): ResponseInterface
    {
        return $this->response;
    }

    /**
     * Problem details object the server sent (RFC 7807), empty when it sent none
     *
     * @return array<string, mixed>
     */
    public function getProblem(): array
    {
        return $this->problem;
    }

    /**
     * Problem type URI, one of the constants of this class for a JMAP request level error, null when the server sent none
     */
    public function getProblemType(): ?string
    {
        $type = $this->problem['type'] ?? null;
        return is_string($type) ? $type : null;
    }
}
