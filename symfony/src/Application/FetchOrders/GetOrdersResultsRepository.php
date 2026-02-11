<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

interface GetOrdersResultsRepository
{
    public function save(string $key, array $getOrdersResults): void;

    public function find(string $key): ?array;

    public function delete(string $key): void;
}
