<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

final readonly class GetOrders
{
    public function __construct(
        private Connector $connector,
        private OrderMapper $orderMapper,
    ) {
    }

    public function execute(): array
    {
        // Pagination ignored for the sake of simplicity
        $rawOrders = $this->connector->call('getOrders')['orders'];

        return array_map(
            fn(array $rawOrder) => $this->orderMapper->map($rawOrder),
            $rawOrders
        );
    }
}
