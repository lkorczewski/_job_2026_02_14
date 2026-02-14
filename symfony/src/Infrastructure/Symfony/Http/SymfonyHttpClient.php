<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Http;

use App\Infrastructure\HttpClient;
use App\Infrastructure\HttpClientException;
use Exception;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class SymfonyHttpClient implements HttpClient
{
    public function __construct(private HttpClientInterface $client)
    {
    }

    public function post(string $url, array $headers = [], array $body = []): array
    {
        try {
            return $this->client->request('POST', $url, [
                'headers' => $headers,
                'body' => $body,
            ])->toArray();
        } catch (Exception $exception) {
            throw new HttpClientException(
                message: $exception->getMessage(),
                previous: $exception
            );
        }
    }
}
