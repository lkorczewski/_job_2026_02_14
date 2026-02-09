<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Http;

use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class Client
{
    public function __construct(private HttpClientInterface $client)
    {
    }

    public function post(string $url, array $options = []): array
    {
        return $this->client->request('POST', $url, $options)->toArray();
    }
}
