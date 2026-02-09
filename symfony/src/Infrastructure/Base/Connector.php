<?php

declare(strict_types = 1);

namespace App\Infrastructure\Base;

use App\Infrastructure\Symfony\Http\Client;

readonly class Connector
{
    public function __construct(
        private Client $client,
        private string $url,
        private string $token,
    ) {
    }

    public function call(string $method, array $parameters = []): array
    {
        return $this->client->post($this->url, [
            'headers' => ['X-BLToken' => $this->token],
            'body' => [
                'method' => $method,
                'parameters' => json_encode($parameters),
            ],
        ]);
    }
}
