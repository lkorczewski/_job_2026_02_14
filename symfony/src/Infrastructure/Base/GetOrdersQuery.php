<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

final readonly class GetOrdersQuery
{
    public function __construct(
        private Connector $connector,
        private OrderMapper $orderMapper,
    ) {
    }

    public function execute(?string $source = null): array
    {
        $parameters = $source !== null ? ['filter_order_source' => $source] : [];

        // Pagination ignored for the sake of simplicity
        $result = $this->connector->call('getOrders', $parameters);

        if ($result['status'] !== 'SUCCESS') {
            return [];
        }

        return array_map(
            fn(array $rawOrder) => $this->orderMapper->map($rawOrder),
            $result['orders']
        );
    }
}
