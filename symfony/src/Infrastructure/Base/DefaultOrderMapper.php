<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

use App\Domain\Order\Order;

final readonly class DefaultOrderMapper implements OrderMapper
{
    public function __construct(private DefaultOrderProductMapper $orderProductMapper)
    {
    }

    public function map(array $order): Order
    {
        return new Order(
            orderId: $order['order_id'],
            orderSource: $order['order_source'],
            products: array_map(
                fn($product) => $this->orderProductMapper->map($product),
                $order['products'],
            ),
        );
    }
}
