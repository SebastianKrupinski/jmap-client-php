<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit\Responses;

use JmapClient\Exceptions\Method\ForbiddenException;
use JmapClient\Exceptions\Method\StateMismatchException;
use JmapClient\Exceptions\MethodException;
use JmapClient\Responses\ResponseBundle;
use JmapClient\Responses\ResponseClasses;
use JmapClient\Responses\ResponseException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ResponseExceptionTest extends TestCase
{
    public function testDeserializesRequestTooLargeError(): void
    {
        $bundle = new ResponseBundle([
            'methodResponses' => [[
                'error',
                [
                    'type' => 'requestTooLarge',
                    'description' => 'The number of ids requested by the client exceeds the maximum number the server is willing to process in a single method call.',
                ],
                'get-1',
            ]],
            'sessionState' => 'session-1',
        ]);

        $response = $bundle->first();

        $this->assertInstanceOf(ResponseException::class, $response);
        $this->assertSame(ResponseException::REQUEST_TOO_LARGE, $response->type());
        $this->assertSame('get-1', $response->identifier());
        $this->assertStringContainsString('exceeds the maximum number', $response->description());
    }

    public static function rfcErrorTypes(): array
    {
        return [
            [ResponseException::SERVER_UNAVAILABLE, 'serverUnavailable'],
            [ResponseException::SERVER_FAIL, 'serverFail'],
            [ResponseException::SERVER_PARTIAL_FAIL, 'serverPartialFail'],
            [ResponseException::UNKNOWN_METHOD, 'unknownMethod'],
            [ResponseException::INVALID_ARGUMENTS, 'invalidArguments'],
            [ResponseException::INVALID_RESULT_REFERENCE, 'invalidResultReference'],
            [ResponseException::FORBIDDEN, 'forbidden'],
            [ResponseException::ACCOUNT_NOT_FOUND, 'accountNotFound'],
            [ResponseException::ACCOUNT_NOT_SUPPORTED_BY_METHOD, 'accountNotSupportedByMethod'],
            [ResponseException::ACCOUNT_READ_ONLY, 'accountReadOnly'],
            [ResponseException::REQUEST_TOO_LARGE, 'requestTooLarge'],
            [ResponseException::CANNOT_CALCULATE_CHANGES, 'cannotCalculateChanges'],
            [ResponseException::STATE_MISMATCH, 'stateMismatch'],
            [ResponseException::FROM_ACCOUNT_NOT_FOUND, 'fromAccountNotFound'],
            [ResponseException::FROM_ACCOUNT_NOT_SUPPORTED_BY_METHOD, 'fromAccountNotSupportedByMethod'],
            [ResponseException::ANCHOR_NOT_FOUND, 'anchorNotFound'],
            [ResponseException::UNSUPPORTED_SORT, 'unsupportedSort'],
            [ResponseException::UNSUPPORTED_FILTER, 'unsupportedFilter'],
            [ResponseException::TOO_MANY_CHANGES, 'tooManyChanges'],
        ];
    }

    #[DataProvider('rfcErrorTypes')]
    public function testErrorTypeMatchesRfcName(string $constant, string $expected): void
    {
        $response = new ResponseException(['error', ['type' => $expected], 'call-1']);

        $this->assertSame($expected, $constant);
        $this->assertSame($constant, $response->type());
    }

    public function testExceptionIsTheTypedMethodExceptionWithoutThrowing(): void
    {
        $previous = new \RuntimeException('cause');
        $response = new ResponseException(['error', ['type' => ResponseException::STATE_MISMATCH, 'description' => 'state changed'], 'set-1']);

        $exception = $response->exception($previous);

        $this->assertInstanceOf(StateMismatchException::class, $exception);
        $this->assertSame('set-1', $exception->identifier());
        $this->assertSame('stateMismatch: state changed', $exception->getMessage());
        $this->assertSame($previous, $exception->getPrevious());
        $this->assertNotSame($exception, $response->exception(), 'a new exception is built on every call');
    }

    public function testBundleReturnsTypedExceptions(): void
    {
        $bundle = new ResponseBundle(['methodResponses' => [
            ['error', ['type' => 'stateMismatch', 'description' => 'state changed'], 'set-1'],
            ['error', ['type' => 'vendorSpecificError'], 'set-2'],
        ]]);

        $this->assertInstanceOf(ResponseException::class, $bundle->response(0));
        $this->assertSame(StateMismatchException::class, $bundle->response(0)::class);
        $this->assertSame('set-1', $bundle->response(0)->identifier());
        $this->assertSame(MethodException::class, $bundle->response(1)::class);
    }

    public function testResponseCanBeThrown(): void
    {
        $bundle = new ResponseBundle(['methodResponses' => [['error', ['type' => 'forbidden', 'description' => 'no access'], 'set-1']]]);

        $this->expectException(ResponseException::class);
        $this->expectExceptionMessage('forbidden: no access');
        throw $bundle->first();
    }

    public function testBundleKeepsAConfiguredErrorClass(): void
    {
        $custom = new class () extends ResponseException {};
        $class = ResponseClasses::getCommand('error');
        ResponseClasses::setCommand('error', $custom::class);
        try {
            $bundle = new ResponseBundle(['methodResponses' => [['error', ['type' => 'forbidden'], 'set-1']]]);
        } finally {
            ResponseClasses::setCommand('error', $class);
        }

        $this->assertSame($custom::class, $bundle->first()::class);
        $this->assertInstanceOf(ForbiddenException::class, $bundle->first()->exception());
    }
}
