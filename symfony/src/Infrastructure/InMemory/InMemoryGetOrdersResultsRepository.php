<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory;

use App\Application\FetchOrders\GetOrdersResultsRepository;

final class InMemoryGetOrdersResultsRepository implements GetOrdersResultsRepository
{
    private array $getOrdersResults;

    public function __construct()
    {
        $this->getOrdersResults = [];
    }

    public function save(string $key, array $getOrdersResults): void
    {
        $this->getOrdersResults[$key] = $getOrdersResults;
    }

    public function find(string $key): ?array
    {
        return $this->getOrdersResults[$key] ?? null;
    }

    public function delete(string $key): void
    {
        unset($this->getOrdersResults[$key]);
    }
}
