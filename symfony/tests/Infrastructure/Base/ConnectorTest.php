<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

use App\Infrastructure\HttpClient;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class ConnectorTest extends TestCase
{
    private HttpClient & MockObject $client;

    protected function setUp(): void
    {
        $this->client = $this->createMock(HttpClient::class);
    }

    public function testItCallsClientWithProperPayload(): void
    {
        $this->client->expects($this->once())
            ->method('post')
            ->with(
                'https://api.test.com',
                [
                    'headers' => ['X-BLToken' => 'TOKEN'],
                    'body' => [
                        'method' => 'getOrders',
                        'parameters' => '{"limit":10}',
                    ],
                ]
            )
            ->willReturn(['status' => 'OK']);

        $connector = new Connector($this->client, 'https://api.test.com', 'TOKEN');

        $response = $connector->call('getOrders', ['limit' => 10]);

        $this->assertSame(['status' => 'OK'], $response);
    }
}
