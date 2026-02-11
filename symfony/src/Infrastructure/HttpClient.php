<?php

namespace App\Infrastructure;

interface HttpClient
{
    public function post(
        string $url,
        array $options = []
    ): array;
}
