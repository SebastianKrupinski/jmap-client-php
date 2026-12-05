<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Sebastian Krupinski <krupinski01@gmail.com>
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace JmapClient\Tests\Unit;

use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use JmapClient\Authentication\None;
use JmapClient\Client;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Test cases for the blob download and upload locations built from the session URL templates
 */
class ClientBlobTest extends TestCase
{
    private const SESSION = '{'
        . '"apiUrl":"https://jmap.example.com/api/",'
        . '"downloadUrl":"https://jmap.example.com/download/{accountId}/{blobId}/{name}?accept={type}",'
        . '"uploadUrl":"https://jmap.example.com/upload/{accountId}/"'
        . '}';

    private ClientInterface $http;

    /**
     * Build a connected client backed by a spy transport that records outgoing requests
     */
    private function client(): Client
    {
        $this->http = new class () implements ClientInterface {
            /** @var RequestInterface[] */
            public array $recorded = [];

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                $this->recorded[] = $request;
                return new Response(200, [], count($this->recorded) === 1 ? ClientBlobTest::session() : 'payload');
            }
        };

        $factory = new HttpFactory();
        $client = new Client('jmap.example.com', new None(), $this->http, $factory, $factory);
        $client->connect();

        return $client;
    }

    public static function session(): string
    {
        return self::SESSION;
    }

    private function lastLocation(): string
    {
        return (string)end($this->http->recorded)->getUri();
    }

    public function testDownloadEncodesTemplateValues(): void
    {
        $client = $this->client();
        $data = null;

        $client->download('A1', 'B1', $data, 'application/pdf', 'my report.pdf');

        $this->assertSame('https://jmap.example.com/download/A1/B1/my%20report.pdf?accept=application%2Fpdf', $this->lastLocation());
        $this->assertSame('payload', $data);
    }

    public function testDownloadEncodesReservedCharacters(): void
    {
        $client = $this->client();
        $data = null;

        $client->download('A1', 'B1', $data, 'text/plain', 'a&b/c?{type}.txt');

        $this->assertSame('https://jmap.example.com/download/A1/B1/a%26b%2Fc%3F%7Btype%7D.txt?accept=text%2Fplain', $this->lastLocation());
    }

    public function testDownloadStreamEncodesTemplateValues(): void
    {
        $client = $this->client();

        $stream = $client->downloadStream('A1', 'B1', 'image/png', 'photo 1.png');

        $this->assertSame('https://jmap.example.com/download/A1/B1/photo%201.png?accept=image%2Fpng', $this->lastLocation());
        $this->assertSame('payload', (string)$stream);
    }

    public function testUploadEncodesAccount(): void
    {
        $client = $this->client();
        $data = 'content';

        $client->upload('shared account', 'text/plain', $data);

        $this->assertSame('https://jmap.example.com/upload/shared%20account/', $this->lastLocation());
    }
}
