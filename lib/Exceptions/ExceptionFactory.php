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
     *
     * @param array{0: string, 1: array<string, mixed>, 2?: string} $response error response the server sent
     */
    public static function fromMethodResponse(array $response, ?\Throwable $previous = null): MethodException
    {
        return match ($response[ResponseException::RESPONSE_OBJECT]['type'] ?? null) {
            // applicable to any method (RFC 8620 section 3.6.2)
            ResponseException::SERVER_UNAVAILABLE => new Method\ServerUnavailableException($response, $previous),
            ResponseException::SERVER_FAIL => new Method\ServerFailException($response, $previous),
            ResponseException::SERVER_PARTIAL_FAIL => new Method\ServerPartialFailException($response, $previous),
            ResponseException::UNKNOWN_METHOD => new Method\UnknownMethodException($response, $previous),
            ResponseException::INVALID_ARGUMENTS => new Method\InvalidArgumentsException($response, $previous),
            ResponseException::INVALID_RESULT_REFERENCE => new Method\InvalidResultReferenceException($response, $previous),
            ResponseException::FORBIDDEN => new Method\ForbiddenException($response, $previous),
            ResponseException::ACCOUNT_NOT_FOUND => new Method\AccountNotFoundException($response, $previous),
            ResponseException::ACCOUNT_NOT_SUPPORTED_BY_METHOD => new Method\AccountNotSupportedByMethodException($response, $previous),
            ResponseException::ACCOUNT_READ_ONLY => new Method\AccountReadOnlyException($response, $previous),
            // method specific (RFC 8620 sections 5.1 to 5.6)
            ResponseException::REQUEST_TOO_LARGE => new Method\RequestTooLargeException($response, $previous),
            ResponseException::CANNOT_CALCULATE_CHANGES => new Method\CannotCalculateChangesException($response, $previous),
            ResponseException::STATE_MISMATCH => new Method\StateMismatchException($response, $previous),
            ResponseException::FROM_ACCOUNT_NOT_FOUND => new Method\FromAccountNotFoundException($response, $previous),
            ResponseException::FROM_ACCOUNT_NOT_SUPPORTED_BY_METHOD => new Method\FromAccountNotSupportedByMethodException($response, $previous),
            ResponseException::ANCHOR_NOT_FOUND => new Method\AnchorNotFoundException($response, $previous),
            ResponseException::UNSUPPORTED_SORT => new Method\UnsupportedSortException($response, $previous),
            ResponseException::UNSUPPORTED_FILTER => new Method\UnsupportedFilterException($response, $previous),
            ResponseException::TOO_MANY_CHANGES => new Method\TooManyChangesException($response, $previous),
            default => new MethodException($response, $previous),
        };
    }

    /**
     * The exception for an error of a single object, a plain ObjectException when the type is not known
     *
     * @param array<string, mixed> $error SetError object the server sent
     */
    public static function fromObjectError(array $error, ?\Throwable $previous = null): ObjectException
    {
        return match ($error['type'] ?? null) {
            ObjectException::NOT_FOUND => new Object\NotFoundException($error, $previous),
            ObjectException::FORBIDDEN => new Object\ForbiddenException($error, $previous),
            ObjectException::FORBIDDEN_FROM => new Object\ForbiddenFromException($error, $previous),
            ObjectException::OVER_QUOTA => new Object\OverQuotaException($error, $previous),
            ObjectException::TOO_LARGE => new Object\TooLargeException($error, $previous),
            ObjectException::RATE_LIMIT => new Object\RateLimitException($error, $previous),
            ObjectException::INVALID_PROPERTIES => new Object\InvalidPropertiesException($error, $previous),
            ObjectException::SINGLETON => new Object\SingletonException($error, $previous),
            ObjectException::WILL_DESTROY => new Object\WillDestroyException($error, $previous),
            ObjectException::INVALID_PATCH => new Object\InvalidPatchException($error, $previous),
            ObjectException::ALREADY_EXISTS => new Object\AlreadyExistsException($error, $previous),
            ObjectException::MAILBOX_HAS_CHILD => new Object\MailboxHasChildException($error, $previous),
            ObjectException::MAILBOX_HAS_EMAIL => new Object\MailboxHasEmailException($error, $previous),
            ObjectException::BLOB_NOT_FOUND => new Object\BlobNotFoundException($error, $previous),
            ObjectException::TOO_MANY_KEYWORDS => new Object\TooManyKeywordsException($error, $previous),
            ObjectException::TOO_MANY_MAILBOXES => new Object\TooManyMailboxesException($error, $previous),
            ObjectException::INVALID_EMAIL => new Object\InvalidEmailException($error, $previous),
            ObjectException::TOO_MANY_RECIPIENTS => new Object\TooManyRecipientsException($error, $previous),
            ObjectException::NO_RECIPIENTS => new Object\NoRecipientsException($error, $previous),
            ObjectException::INVALID_RECIPIENTS => new Object\InvalidRecipientsException($error, $previous),
            ObjectException::FORBIDDEN_MAIL_FROM => new Object\ForbiddenMailFromException($error, $previous),
            ObjectException::FORBIDDEN_TO_SEND => new Object\ForbiddenToSendException($error, $previous),
            ObjectException::CANNOT_UNSEND => new Object\CannotUnsendException($error, $previous),
            ObjectException::INVALID_SIEVE => new Object\InvalidSieveException($error, $previous),
            ObjectException::SIEVE_IS_ACTIVE => new Object\SieveIsActiveException($error, $previous),
            ObjectException::ADDRESS_BOOK_HAS_CONTENTS => new Object\AddressBookHasContentsException($error, $previous),
            ObjectException::CALENDAR_HAS_EVENT => new Object\CalendarHasEventException($error, $previous),
            ObjectException::NO_SUPPORTED_SCHEDULE_METHODS => new Object\NoSupportedScheduleMethodsException($error, $previous),
            ObjectException::NODE_HAS_CHILDREN => new Object\NodeHasChildrenException($error, $previous),
            ObjectException::TASK_LIST_HAS_TASK => new Object\TaskListHasTaskException($error, $previous),
            ObjectException::MDN_ALREADY_SENT => new Object\MdnAlreadySentException($error, $previous),
            default => new ObjectException($error, $previous),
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
            RequestException::UNKNOWN_CAPABILITY => new Request\UnknownCapabilityException($request, $response, $previous, $problem),
            RequestException::NOT_JSON => new Request\NotJsonException($request, $response, $previous, $problem),
            RequestException::NOT_REQUEST => new Request\NotRequestException($request, $response, $previous, $problem),
            RequestException::LIMIT => new Request\LimitException($request, $response, $previous, $problem),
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
