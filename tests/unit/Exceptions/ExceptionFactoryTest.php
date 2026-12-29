<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Exceptions;

use GuzzleHttp\Psr7\NoSeekStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Stream;
use JmapClient\Exceptions\ExceptionFactory;
use JmapClient\Exceptions\Method\AccountNotFoundException;
use JmapClient\Exceptions\Method\AccountNotSupportedByMethodException;
use JmapClient\Exceptions\Method\AccountReadOnlyException;
use JmapClient\Exceptions\Method\AnchorNotFoundException;
use JmapClient\Exceptions\Method\CannotCalculateChangesException;
use JmapClient\Exceptions\Method\ForbiddenException;
use JmapClient\Exceptions\Method\FromAccountNotFoundException;
use JmapClient\Exceptions\Method\FromAccountNotSupportedByMethodException;
use JmapClient\Exceptions\Method\InvalidArgumentsException;
use JmapClient\Exceptions\Method\InvalidResultReferenceException;
use JmapClient\Exceptions\Method\RequestTooLargeException;
use JmapClient\Exceptions\Method\ServerFailException;
use JmapClient\Exceptions\Method\ServerPartialFailException;
use JmapClient\Exceptions\Method\ServerUnavailableException;
use JmapClient\Exceptions\Method\StateMismatchException;
use JmapClient\Exceptions\Method\TooManyChangesException;
use JmapClient\Exceptions\Method\UnknownMethodException;
use JmapClient\Exceptions\Method\UnsupportedFilterException;
use JmapClient\Exceptions\Method\UnsupportedSortException;
use JmapClient\Exceptions\MethodException;
use JmapClient\Exceptions\Object\AddressBookHasContentsException;
use JmapClient\Exceptions\Object\AlreadyExistsException;
use JmapClient\Exceptions\Object\BlobNotFoundException;
use JmapClient\Exceptions\Object\CalendarHasEventException;
use JmapClient\Exceptions\Object\CannotUnsendException;
use JmapClient\Exceptions\Object\ForbiddenException as ObjectForbiddenException;
use JmapClient\Exceptions\Object\ForbiddenFromException;
use JmapClient\Exceptions\Object\ForbiddenMailFromException;
use JmapClient\Exceptions\Object\ForbiddenToSendException;
use JmapClient\Exceptions\Object\InvalidEmailException;
use JmapClient\Exceptions\Object\InvalidPatchException;
use JmapClient\Exceptions\Object\InvalidPropertiesException;
use JmapClient\Exceptions\Object\InvalidRecipientsException;
use JmapClient\Exceptions\Object\InvalidSieveException;
use JmapClient\Exceptions\Object\MailboxHasChildException;
use JmapClient\Exceptions\Object\MailboxHasEmailException;
use JmapClient\Exceptions\Object\MdnAlreadySentException;
use JmapClient\Exceptions\Object\NodeHasChildrenException;
use JmapClient\Exceptions\Object\NoRecipientsException;
use JmapClient\Exceptions\Object\NoSupportedScheduleMethodsException;
use JmapClient\Exceptions\Object\NotFoundException;
use JmapClient\Exceptions\Object\OverQuotaException;
use JmapClient\Exceptions\Object\RateLimitException;
use JmapClient\Exceptions\Object\SieveIsActiveException;
use JmapClient\Exceptions\Object\SingletonException;
use JmapClient\Exceptions\Object\TaskListHasTaskException;
use JmapClient\Exceptions\Object\TooLargeException;
use JmapClient\Exceptions\Object\TooManyKeywordsException;
use JmapClient\Exceptions\Object\TooManyMailboxesException;
use JmapClient\Exceptions\Object\TooManyRecipientsException;
use JmapClient\Exceptions\Object\WillDestroyException;
use JmapClient\Exceptions\ObjectException;
use JmapClient\Exceptions\Request\LimitException;
use JmapClient\Exceptions\Request\NotJsonException;
use JmapClient\Exceptions\Request\NotRequestException;
use JmapClient\Exceptions\Request\UnknownCapabilityException;
use JmapClient\Exceptions\RequestException;
use JmapClient\Responses\ResponseException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ExceptionFactoryTest extends TestCase
{
    /**
     * @return iterable<string, array{string, class-string<MethodException>}>
     */
    public static function methodErrors(): iterable
    {
        yield 'serverUnavailable' => [ResponseException::SERVER_UNAVAILABLE, ServerUnavailableException::class];
        yield 'serverFail' => [ResponseException::SERVER_FAIL, ServerFailException::class];
        yield 'serverPartialFail' => [ResponseException::SERVER_PARTIAL_FAIL, ServerPartialFailException::class];
        yield 'unknownMethod' => [ResponseException::UNKNOWN_METHOD, UnknownMethodException::class];
        yield 'invalidArguments' => [ResponseException::INVALID_ARGUMENTS, InvalidArgumentsException::class];
        yield 'invalidResultReference' => [ResponseException::INVALID_RESULT_REFERENCE, InvalidResultReferenceException::class];
        yield 'forbidden' => [ResponseException::FORBIDDEN, ForbiddenException::class];
        yield 'accountNotFound' => [ResponseException::ACCOUNT_NOT_FOUND, AccountNotFoundException::class];
        yield 'accountNotSupportedByMethod' => [ResponseException::ACCOUNT_NOT_SUPPORTED_BY_METHOD, AccountNotSupportedByMethodException::class];
        yield 'accountReadOnly' => [ResponseException::ACCOUNT_READ_ONLY, AccountReadOnlyException::class];
        yield 'requestTooLarge' => [ResponseException::REQUEST_TOO_LARGE, RequestTooLargeException::class];
        yield 'cannotCalculateChanges' => [ResponseException::CANNOT_CALCULATE_CHANGES, CannotCalculateChangesException::class];
        yield 'stateMismatch' => [ResponseException::STATE_MISMATCH, StateMismatchException::class];
        yield 'fromAccountNotFound' => [ResponseException::FROM_ACCOUNT_NOT_FOUND, FromAccountNotFoundException::class];
        yield 'fromAccountNotSupportedByMethod' => [ResponseException::FROM_ACCOUNT_NOT_SUPPORTED_BY_METHOD, FromAccountNotSupportedByMethodException::class];
        yield 'anchorNotFound' => [ResponseException::ANCHOR_NOT_FOUND, AnchorNotFoundException::class];
        yield 'unsupportedSort' => [ResponseException::UNSUPPORTED_SORT, UnsupportedSortException::class];
        yield 'unsupportedFilter' => [ResponseException::UNSUPPORTED_FILTER, UnsupportedFilterException::class];
        yield 'tooManyChanges' => [ResponseException::TOO_MANY_CHANGES, TooManyChangesException::class];
    }

    /**
     * @param class-string<MethodException> $class
     */
    #[DataProvider('methodErrors')]
    public function testEveryMethodErrorHasItsOwnException(string $type, string $class): void
    {
        $previous = new \RuntimeException('cause');
        $response = ['error', ['type' => $type, 'description' => 'details'], '0'];

        $exception = ExceptionFactory::fromMethodResponse($response, $previous);

        $this->assertSame($class, $exception::class);
        $this->assertInstanceOf(MethodException::class, $exception);
        $this->assertInstanceOf(ResponseException::class, $exception);
        $this->assertSame($type, $exception->type());
        $this->assertSame($type, $exception->getType());
        $this->assertSame('details', $exception->description());
        $this->assertSame('0', $exception->identifier());
        $this->assertSame($type . ': details', $exception->getMessage());
        $this->assertSame($exception, $exception->getResponse());
        $this->assertSame($previous, $exception->getPrevious());
    }

    public function testEveryDefinedMethodErrorIsMapped(): void
    {
        $constants = (new \ReflectionClass(ResponseException::class))->getConstants();
        $types = array_filter($constants, 'is_string');
        $mapped = array_map(fn (array $case): string => $case[0], iterator_to_array(self::methodErrors(), false));

        $this->assertEqualsCanonicalizing(array_values($types), $mapped);
    }

    public function testUnknownMethodErrorIsMethodException(): void
    {
        $response = ['error', ['type' => 'vendorSpecificError', 'description' => 'details'], '0'];

        $exception = ExceptionFactory::fromMethodResponse($response);

        $this->assertSame(MethodException::class, $exception::class);
        $this->assertSame('vendorSpecificError: details', $exception->getMessage());
    }

    /**
     * @return iterable<string, array{string, class-string<ObjectException>}>
     */
    public static function objectErrors(): iterable
    {
        yield 'notFound' => [ObjectException::NOT_FOUND, NotFoundException::class];
        yield 'forbidden' => [ObjectException::FORBIDDEN, ObjectForbiddenException::class];
        yield 'forbiddenFrom' => [ObjectException::FORBIDDEN_FROM, ForbiddenFromException::class];
        yield 'overQuota' => [ObjectException::OVER_QUOTA, OverQuotaException::class];
        yield 'tooLarge' => [ObjectException::TOO_LARGE, TooLargeException::class];
        yield 'rateLimit' => [ObjectException::RATE_LIMIT, RateLimitException::class];
        yield 'invalidProperties' => [ObjectException::INVALID_PROPERTIES, InvalidPropertiesException::class];
        yield 'singleton' => [ObjectException::SINGLETON, SingletonException::class];
        yield 'willDestroy' => [ObjectException::WILL_DESTROY, WillDestroyException::class];
        yield 'invalidPatch' => [ObjectException::INVALID_PATCH, InvalidPatchException::class];
        yield 'alreadyExists' => [ObjectException::ALREADY_EXISTS, AlreadyExistsException::class];
        yield 'mailboxHasChild' => [ObjectException::MAILBOX_HAS_CHILD, MailboxHasChildException::class];
        yield 'mailboxHasEmail' => [ObjectException::MAILBOX_HAS_EMAIL, MailboxHasEmailException::class];
        yield 'blobNotFound' => [ObjectException::BLOB_NOT_FOUND, BlobNotFoundException::class];
        yield 'tooManyKeywords' => [ObjectException::TOO_MANY_KEYWORDS, TooManyKeywordsException::class];
        yield 'tooManyMailboxes' => [ObjectException::TOO_MANY_MAILBOXES, TooManyMailboxesException::class];
        yield 'invalidEmail' => [ObjectException::INVALID_EMAIL, InvalidEmailException::class];
        yield 'tooManyRecipients' => [ObjectException::TOO_MANY_RECIPIENTS, TooManyRecipientsException::class];
        yield 'noRecipients' => [ObjectException::NO_RECIPIENTS, NoRecipientsException::class];
        yield 'invalidRecipients' => [ObjectException::INVALID_RECIPIENTS, InvalidRecipientsException::class];
        yield 'forbiddenMailFrom' => [ObjectException::FORBIDDEN_MAIL_FROM, ForbiddenMailFromException::class];
        yield 'forbiddenToSend' => [ObjectException::FORBIDDEN_TO_SEND, ForbiddenToSendException::class];
        yield 'cannotUnsend' => [ObjectException::CANNOT_UNSEND, CannotUnsendException::class];
        yield 'invalidSieve' => [ObjectException::INVALID_SIEVE, InvalidSieveException::class];
        yield 'sieveIsActive' => [ObjectException::SIEVE_IS_ACTIVE, SieveIsActiveException::class];
        yield 'addressBookHasContents' => [ObjectException::ADDRESS_BOOK_HAS_CONTENTS, AddressBookHasContentsException::class];
        yield 'calendarHasEvent' => [ObjectException::CALENDAR_HAS_EVENT, CalendarHasEventException::class];
        yield 'noSupportedScheduleMethods' => [ObjectException::NO_SUPPORTED_SCHEDULE_METHODS, NoSupportedScheduleMethodsException::class];
        yield 'nodeHasChildren' => [ObjectException::NODE_HAS_CHILDREN, NodeHasChildrenException::class];
        yield 'taskListHasTask' => [ObjectException::TASK_LIST_HAS_TASK, TaskListHasTaskException::class];
        yield 'mdnAlreadySent' => [ObjectException::MDN_ALREADY_SENT, MdnAlreadySentException::class];
    }

    /**
     * @param class-string<ObjectException> $class
     */
    #[DataProvider('objectErrors')]
    public function testEveryObjectErrorHasItsOwnException(string $type, string $class): void
    {
        $previous = new \RuntimeException('cause');
        $error = ['type' => $type, 'description' => 'details'];

        $exception = ExceptionFactory::fromObjectError($error, $previous);

        $this->assertSame($class, $exception::class);
        $this->assertInstanceOf(ObjectException::class, $exception);
        $this->assertSame($type, $exception->getType());
        $this->assertSame('details', $exception->getDescription());
        $this->assertSame($type . ': details', $exception->getMessage());
        $this->assertSame($error, $exception->getError());
        $this->assertSame($previous, $exception->getPrevious());
    }

    public function testEveryDefinedObjectErrorIsMapped(): void
    {
        $types = (new \ReflectionClass(ObjectException::class))->getConstants();
        $mapped = array_map(fn (array $case): string => $case[0], iterator_to_array(self::objectErrors(), false));

        $this->assertEqualsCanonicalizing(array_values($types), $mapped);
    }

    public function testUnknownObjectErrorIsSetException(): void
    {
        $exception = ExceptionFactory::fromObjectError(['type' => 'vendorSpecificError']);

        $this->assertSame(ObjectException::class, $exception::class);
        $this->assertSame('vendorSpecificError', $exception->getType());
        $this->assertSame('', $exception->getDescription());
    }

    /**
     * @return iterable<string, array{string, string, string, mixed, mixed}>
     */
    public static function objectErrorDetails(): iterable
    {
        yield 'invalidProperties' => [ObjectException::INVALID_PROPERTIES, 'properties', 'getProperties', ['subject'], []];
        yield 'invalidEmail' => [ObjectException::INVALID_EMAIL, 'properties', 'getProperties', ['from'], []];
        yield 'blobNotFound' => [ObjectException::BLOB_NOT_FOUND, 'notFound', 'getNotFound', ['blob-1'], []];
        yield 'invalidRecipients' => [ObjectException::INVALID_RECIPIENTS, 'invalidRecipients', 'getInvalidRecipients', ['invalid'], []];
        yield 'alreadyExists' => [ObjectException::ALREADY_EXISTS, 'existingId', 'getExistingId', 'e0', null];
        yield 'tooManyRecipients' => [ObjectException::TOO_MANY_RECIPIENTS, 'maxRecipients', 'getMaxRecipients', 50, null];
        yield 'tooLarge' => [ObjectException::TOO_LARGE, 'maxSize', 'getMaxSize', 1024, null];
    }

    #[DataProvider('objectErrorDetails')]
    public function testObjectErrorDetails(string $type, string $property, string $method, mixed $value, mixed $missing): void
    {
        $this->assertSame($value, ExceptionFactory::fromObjectError(['type' => $type, $property => $value])->$method());
        $this->assertSame($missing, ExceptionFactory::fromObjectError(['type' => $type])->$method());
    }

    /**
     * @return iterable<string, array{string, class-string<RequestException>}>
     */
    public static function requestProblems(): iterable
    {
        yield 'unknownCapability' => [RequestException::UNKNOWN_CAPABILITY, UnknownCapabilityException::class];
        yield 'notJSON' => [RequestException::NOT_JSON, NotJsonException::class];
        yield 'notRequest' => [RequestException::NOT_REQUEST, NotRequestException::class];
        yield 'limit' => [RequestException::LIMIT, LimitException::class];
    }

    /**
     * @param class-string<RequestException> $class
     */
    #[DataProvider('requestProblems')]
    public function testEveryRequestProblemHasItsOwnException(string $type, string $class): void
    {
        $previous = new \RuntimeException('cause');
        $request = new Request('POST', 'https://jmap.example.com/api');
        $body = json_encode(['type' => $type, 'status' => 400, 'detail' => 'details']);
        $response = new Response(400, ['Content-Type' => 'application/problem+json'], $body);

        $exception = ExceptionFactory::fromRequestProblem($request, $response, $previous);

        $this->assertSame($class, $exception::class);
        $this->assertInstanceOf(RequestException::class, $exception);
        $this->assertSame($type, $exception->getProblemType());
        $this->assertSame('details', $exception->getProblem()['detail']);
        $this->assertSame('Request to https://jmap.example.com/api failed with status 400 Bad Request: details', $exception->getMessage());
        $this->assertSame(400, $exception->getCode());
        $this->assertSame($request, $exception->getRequest());
        $this->assertSame($response, $exception->getResponse());
        $this->assertSame($previous, $exception->getPrevious());
        $this->assertSame($body, (string)$exception->getResponse()->getBody(), 'the body remains readable');
    }

    public function testEveryDefinedRequestProblemIsMapped(): void
    {
        $types = (new \ReflectionClass(RequestException::class))->getConstants();
        $mapped = array_map(fn (array $case): string => $case[0], iterator_to_array(self::requestProblems(), false));

        $this->assertEqualsCanonicalizing(array_values($types), $mapped);
    }

    public function testLimitProblemNamesTheLimit(): void
    {
        $request = new Request('POST', 'https://jmap.example.com/api');
        $response = new Response(400, [], json_encode(['type' => RequestException::LIMIT, 'limit' => 'maxSizeRequest']));

        $exception = ExceptionFactory::fromRequestProblem($request, $response);

        $this->assertInstanceOf(LimitException::class, $exception);
        $this->assertSame('maxSizeRequest', $exception->getLimit());
    }

    /**
     * @return iterable<string, array{int, string}>
     */
    public static function otherRequestErrors(): iterable
    {
        yield 'no body' => [401, ''];
        yield 'not JSON' => [500, '<html>Internal Server Error</html>'];
        yield 'JSON without a type' => [400, '{"detail":"bad"}'];
        yield 'another problem type' => [403, '{"type":"about:blank","title":"Forbidden"}'];
    }

    #[DataProvider('otherRequestErrors')]
    public function testOtherRequestErrorsAreRequestExceptions(int $status, string $body): void
    {
        $request = new Request('POST', 'https://jmap.example.com/api');
        $response = new Response($status, [], $body);

        $exception = ExceptionFactory::fromRequestProblem($request, $response);

        $this->assertSame(RequestException::class, $exception::class);
        $this->assertSame($status, $exception->getCode());
    }

    public function testUnseekableBodyIsNotRead(): void
    {
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, json_encode(['type' => RequestException::LIMIT]));
        rewind($stream);
        $body = new NoSeekStream(new Stream($stream));
        $request = new Request('POST', 'https://jmap.example.com/api');
        $response = new Response(400, [], $body);

        $exception = ExceptionFactory::fromRequestProblem($request, $response);

        $this->assertSame(RequestException::class, $exception::class);
        $this->assertSame([], $exception->getProblem());
        $this->assertSame(0, $body->tell(), 'the body was not consumed');
    }
}
