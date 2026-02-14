<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Http;

use App\Infrastructure\HttpClientException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

final class SymfonyHttpClientTest extends TestCase
{
    private HttpClientInterface & MockObject $client;
    private SymfonyHttpClient $symfonyHttpClient;

    protected function setUp(): void
    {
        $this->client = $this->createMock(HttpClientInterface::class);
        $this->symfonyHttpClient = new SymfonyHttpClient($this->client);
    }

    #[DataProvider('postPayloadProvider')]
    public function testPosting(
        array $headers,
        array $body,
        array $resultingOptions
    ): void {
        $response = $this->createMock(ResponseInterface::class);

        $this->client->expects($this->once())
            ->method('request')
            ->with(
                'POST',
                'https://api.test.com/connector.php',
                $resultingOptions,
            )
            ->willReturn($response);

        $response->expects($this->once())
            ->method('toArray')
            ->with()
            ->willReturn(['status' => 'OK']);

        $httpClient = new SymfonyHttpClient($this->client);

        $result = $this->symfonyHttpClient->post(
            url: 'https://api.test.com/connector.php',
            headers: $headers,
            body: $body,
        );

        self::assertSame(['status' => 'OK'], $result);
    }

    public static function postPayloadProvider(): array
    {
        return [
            'with everything' => [
                'headers' => ['X-BLToken' => 'TOKEN'],
                'body' => ['method' => 'getOrders'],
                'resultingOptions' => [
                    'headers' => ['X-BLToken' => 'TOKEN'],
                    'body' => ['method' => 'getOrders'],
                ],
            ],
            'only with token' => [
                'headers' => ['X-BLToken' => 'TOKEN'],
                'body' => [],
                'resultingOptions' => [
                    'headers' => ['X-BLToken' => 'TOKEN'],
                    'body' => [],
                ],
            ],
            'only with body' => [
                'headers' => [],
                'body' => ['method' => 'getOrders'],
                'resultingOptions' => [
                    'body' => ['method' => 'getOrders'],
                    'headers' => [],
                ],
            ],
        ];
    }

    public function testRequestThrowingTransportException(): void
    {
        $this->client->expects($this->once())
            ->method('request')
            ->willThrowException(new class ('Idle timeout reached')
                extends RuntimeException
                implements TransportExceptionInterface {
            });

        $this->expectExceptionObject(new HttpClientException(
            message: 'Idle timeout reached',
            previous: new class ('Idle timeout reached')
                extends RuntimeException
                implements TransportExceptionInterface {
            },
        ));

        $this->symfonyHttpClient->post('https://api.test.com/connector.php');
    }
}
