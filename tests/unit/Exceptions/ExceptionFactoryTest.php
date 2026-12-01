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
use JmapClient\Exceptions\AccountNotFoundException;
use JmapClient\Exceptions\AccountNotSupportedByMethodException;
use JmapClient\Exceptions\AccountReadOnlyException;
use JmapClient\Exceptions\AnchorNotFoundException;
use JmapClient\Exceptions\CannotCalculateChangesException;
use JmapClient\Exceptions\ExceptionFactory;
use JmapClient\Exceptions\ForbiddenException;
use JmapClient\Exceptions\FromAccountNotFoundException;
use JmapClient\Exceptions\FromAccountNotSupportedByMethodException;
use JmapClient\Exceptions\InvalidArgumentsException;
use JmapClient\Exceptions\InvalidResultReferenceException;
use JmapClient\Exceptions\LimitException;
use JmapClient\Exceptions\MethodException;
use JmapClient\Exceptions\NotJsonException;
use JmapClient\Exceptions\NotRequestException;
use JmapClient\Exceptions\RequestException;
use JmapClient\Exceptions\RequestTooLargeException;
use JmapClient\Exceptions\ServerFailException;
use JmapClient\Exceptions\ServerPartialFailException;
use JmapClient\Exceptions\ServerUnavailableException;
use JmapClient\Exceptions\StateMismatchException;
use JmapClient\Exceptions\TooManyChangesException;
use JmapClient\Exceptions\UnknownCapabilityException;
use JmapClient\Exceptions\UnknownMethodException;
use JmapClient\Exceptions\UnsupportedFilterException;
use JmapClient\Exceptions\UnsupportedSortException;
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
        $response = new ResponseException(['error', ['type' => $type, 'description' => 'details'], '0']);

        $exception = ExceptionFactory::fromMethodResponse($response, $previous);

        $this->assertSame($class, $exception::class);
        $this->assertInstanceOf(MethodException::class, $exception);
        $this->assertSame($type, $exception->getType());
        $this->assertSame($type . ': details', $exception->getMessage());
        $this->assertSame($response, $exception->getResponse());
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
        $response = new ResponseException(['error', ['type' => 'vendorSpecificError', 'description' => 'details'], '0']);

        $exception = ExceptionFactory::fromMethodResponse($response);

        $this->assertSame(MethodException::class, $exception::class);
        $this->assertSame('vendorSpecificError: details', $exception->getMessage());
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
