<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

use App\Infrastructure\HttpClient;
use App\Infrastructure\HttpClientException;

final readonly class DefaultConnector implements Connector
{
    public function __construct(
        private HttpClient $client,
        private string $url,
        private string $token,
    ) {
    }

    /**
     * @throws HttpClientException
     */
    public function call(string $method, array $parameters = []): array
    {
        return $this->client->post(
            url: $this->url,
            headers: ['X-BLToken' => $this->token],
            body: [
                'method' => $method,
                'parameters' => json_encode($parameters),
            ],
        );
    }
}
