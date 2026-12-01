<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Exceptions;

use JmapClient\Responses\ResponseException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Builds the exception for an error the server reports, of the subclass for its type where there is one
 *
 * Errors the client detects itself are thrown where they are detected, and are not built here.
 */
final class ExceptionFactory
{
    /**
     * The exception for a method level error (RFC 8620 sections 3.6.2 and 5.1 to 5.6)
     *
     * Every error type RFC 8620 defines has its own subclass, so a caller can catch the ones it
     * recovers from, e.g. CannotCalculateChangesException by fetching everything again. Any other
     * type, such as one a specification extending JMAP defines, is a plain MethodException.
     */
    public static function fromMethodResponse(ResponseException $response, ?\Throwable $previous = null): MethodException
    {
        return match ($response->type()) {
            // applicable to any method (RFC 8620 section 3.6.2)
            ResponseException::SERVER_UNAVAILABLE => new ServerUnavailableException($response, $previous),
            ResponseException::SERVER_FAIL => new ServerFailException($response, $previous),
            ResponseException::SERVER_PARTIAL_FAIL => new ServerPartialFailException($response, $previous),
            ResponseException::UNKNOWN_METHOD => new UnknownMethodException($response, $previous),
            ResponseException::INVALID_ARGUMENTS => new InvalidArgumentsException($response, $previous),
            ResponseException::INVALID_RESULT_REFERENCE => new InvalidResultReferenceException($response, $previous),
            ResponseException::FORBIDDEN => new ForbiddenException($response, $previous),
            ResponseException::ACCOUNT_NOT_FOUND => new AccountNotFoundException($response, $previous),
            ResponseException::ACCOUNT_NOT_SUPPORTED_BY_METHOD => new AccountNotSupportedByMethodException($response, $previous),
            ResponseException::ACCOUNT_READ_ONLY => new AccountReadOnlyException($response, $previous),
            // method specific (RFC 8620 sections 5.1 to 5.6)
            ResponseException::REQUEST_TOO_LARGE => new RequestTooLargeException($response, $previous),
            ResponseException::CANNOT_CALCULATE_CHANGES => new CannotCalculateChangesException($response, $previous),
            ResponseException::STATE_MISMATCH => new StateMismatchException($response, $previous),
            ResponseException::FROM_ACCOUNT_NOT_FOUND => new FromAccountNotFoundException($response, $previous),
            ResponseException::FROM_ACCOUNT_NOT_SUPPORTED_BY_METHOD => new FromAccountNotSupportedByMethodException($response, $previous),
            ResponseException::ANCHOR_NOT_FOUND => new AnchorNotFoundException($response, $previous),
            ResponseException::UNSUPPORTED_SORT => new UnsupportedSortException($response, $previous),
            ResponseException::UNSUPPORTED_FILTER => new UnsupportedFilterException($response, $previous),
            ResponseException::TOO_MANY_CHANGES => new TooManyChangesException($response, $previous),
            default => new MethodException($response, $previous),
        };
    }

    /**
     * The exception for a request the server rejected with an error status (RFC 8620 section 3.6.1)
     *
     * Every request level error type RFC 8620 defines has its own subclass. Any other error, such as
     * an authentication failure or a response without a problem details body, is a plain RequestException.
     */
    public static function fromRequestProblem(RequestInterface $request, ResponseInterface $response, ?\Throwable $previous = null): RequestException
    {
        $problem = self::problemDetails($response);

        return match ($problem['type'] ?? null) {
            RequestException::UNKNOWN_CAPABILITY => new UnknownCapabilityException($request, $response, $previous, $problem),
            RequestException::NOT_JSON => new NotJsonException($request, $response, $previous, $problem),
            RequestException::NOT_REQUEST => new NotRequestException($request, $response, $previous, $problem),
            RequestException::LIMIT => new LimitException($request, $response, $previous, $problem),
            default => new RequestException($request, $response, $previous, $problem),
        };
    }

    /**
     * Problem details object of an error response (RFC 7807), empty when the body is not one
     *
     * The body is only read when it can be rewound, so it remains readable by the caller.
     *
     * @return array<string, mixed>
     */
    private static function problemDetails(ResponseInterface $response): array
    {
        $body = $response->getBody();
        if (!$body->isSeekable()) {
            return [];
        }
        try {
            $body->rewind();
            $content = $body->getContents();
            $body->rewind();
            $problem = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return [];
        }
        return is_array($problem) && is_string($problem['type'] ?? null) ? $problem : [];
    }
}
