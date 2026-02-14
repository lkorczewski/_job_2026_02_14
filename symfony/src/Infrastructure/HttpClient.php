<?php

declare(strict_types=1);

namespace App\Infrastructure;

interface HttpClient
{
    /**
     * @throws HttpClientException
     */
    public function post(
        string $url,
        array $headers = [],
        array $body = [],
    ): array;
}
