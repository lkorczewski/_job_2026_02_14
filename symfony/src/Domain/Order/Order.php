<?php

namespace App\Domain\Order;

class Order
{
    public function __construct(
        public int $orderId,
        public int $orderSource,
        public array $products
    ) {
    }
}
