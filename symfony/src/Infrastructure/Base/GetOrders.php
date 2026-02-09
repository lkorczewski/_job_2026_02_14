<?php

declare(strict_types = 1);

namespace App\Infrastructure\Base;

use App\Infrastructure\Symfony\Http\Client;

readonly class GetOrders
{
    public function __construct(
        private Client $client,
        private string $url,
        private string $token,
    ) {
    }

    public function execute(): array
    {
        $response = $this->client->post($this->url, [
            'headers' => [
                'X-BLToken' => $this->token,
            ],
            'body' => [
                'method' => 'getOrders',
                // 'parameters' => json_encode(['date_from' => 1407341754]),
            ]
        ]);

        return $response['orders'];
    }
}
