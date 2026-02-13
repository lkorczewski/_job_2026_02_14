<?php

declare(strict_types=1);

namespace App\Domain\Order;

interface GetOrdersResultsRepository
{
    public function save(string $key, GetOrdersResult $getOrdersResults): void;

    public function find(string $key): ?GetOrdersResult;

    public function delete(string $key): void;
}
