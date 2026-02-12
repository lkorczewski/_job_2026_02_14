<?php

declare(strict_types=1);

namespace App\Infrastructure;

interface HttpClient
{
    public function post(
        string $url,
        array $headers = [],
        array $body = [],
    ): array;
}
