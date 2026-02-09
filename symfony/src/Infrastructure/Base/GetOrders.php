<?php

declare(strict_types = 1);

namespace App\Infrastructure\Base;

use App\Domain\Order\Order;

readonly class GetOrders
{
    public function __construct(
        private Connector $connector,
        private OrderMapper $orderMapper,
    ) {
    }

    public function execute(): array
    {
        // TODO: Pagination
        $rawOrders = $this->connector->call('getOrders')['orders'];

        return array_map(
            fn(array $rawOrder) => $this->orderMapper->map($rawOrder),
            $rawOrders
        );
    }
}
