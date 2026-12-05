<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit;

use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use JmapClient\Authentication\Basic;
use JmapClient\Authentication\Bearer;
use JmapClient\Authentication\IAuthentication;
use JmapClient\Authentication\JsonBasicCookie;
use JmapClient\Authentication\None;
use JmapClient\Client;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Test cases for the authorization header sent for each authentication method
 */
class ClientAuthenticationTest extends TestCase
{
    private const SESSION = '{"apiUrl":"https://jmap.example.com/api/","username":"user"}';

    private ClientInterface $http;

    /**
     * Build a client backed by a spy transport that records outgoing requests
     * and replies with the queued responses in order.
     */
    private function client(IAuthentication $authentication, ResponseInterface ...$responses): Client
    {
        $this->http = new class (...$responses) implements ClientInterface {
            /** @var RequestInterface[] */
            public array $recorded = [];
            /** @var ResponseInterface[] */
            private array $queue;

            public function __construct(ResponseInterface ...$queue)
            {
                $this->queue = $queue;
            }

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                $this->recorded[] = $request;
                return array_shift($this->queue) ?? new Response(200, [], '{}');
            }
        };

        $factory = new HttpFactory();
        return new Client('jmap.example.com', $authentication, $this->http, $factory, $factory);
    }

    public function testBasicSendsAuthorizationHeader(): void
    {
        $client = $this->client(new Basic('user', 'secret'), new Response(200, [], self::SESSION));

        $client->connect();

        $this->assertSame('Basic ' . base64_encode('user:secret'), $this->http->recorded[0]->getHeaderLine('Authorization'));
    }

    public function testSwitchingToBearerReplacesAuthorizationHeader(): void
    {
        $client = $this->client(new Basic('user', 'secret'), new Response(200, [], self::SESSION));
        $client->setAuthentication(new Bearer('user', 'token'));

        $client->connect();

        $this->assertSame('Bearer token', $this->http->recorded[0]->getHeaderLine('Authorization'));
    }

    public function testSwitchingToNoneClearsAuthorizationHeader(): void
    {
        $client = $this->client(new Basic('user', 'secret'), new Response(200, [], self::SESSION));
        $client->setAuthentication(new None());

        $client->connect();

        $this->assertFalse($this->http->recorded[0]->hasHeader('Authorization'));
    }

    /**
     * JsonBasicCookie does not extend JsonBasic, a header left by a previous
     * authentication must still be cleared from every login exchange
     */
    public function testSwitchingToJsonBasicCookieClearsAuthorizationHeader(): void
    {
        $client = $this->client(
            new Basic('user', 'secret'),
            new Response(200, [], '{"loginId":"1"}'),
            new Response(200, [], '{"loginId":"2"}'),
            new Response(200, [], self::SESSION),
        );
        $client->setAuthentication(new JsonBasicCookie('user', 'secret'));

        $client->connect();

        $this->assertCount(3, $this->http->recorded);
        foreach ($this->http->recorded as $request) {
            $this->assertFalse($request->hasHeader('Authorization'));
        }
    }
}
