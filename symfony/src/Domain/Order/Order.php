<?php

declare(strict_types=1);

namespace App\Domain\Order;

final readonly class Order
{
    public function __construct(
        public int $orderId,
        public string $orderSource,
        public array $products
    ) {
    }
}
