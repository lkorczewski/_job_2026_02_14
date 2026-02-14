<?php

namespace App\Infrastructure\Base;

use App\Infrastructure\HttpClientException;

interface Connector
{
    /**
     * @throws HttpClientException
     */
    public function call(string $method, array $parameters = []): array;
}
