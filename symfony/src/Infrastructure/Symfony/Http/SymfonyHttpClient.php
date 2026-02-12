<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Http;

use App\Infrastructure\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class SymfonyHttpClient implements HttpClient
{
    public function __construct(private HttpClientInterface $client)
    {
    }

    // Array for the sake of simplicity
    public function post(string $url, array $headers = [], array $body = []): array
    {
        return $this->client->request('POST', $url, [
            'headers' => $headers,
            'body' => $body,
        ])->toArray();
    }
}
