<?php

namespace App\Domain\Order;

class OrderProduct
{
    public function __construct(
        public string $name,
        public int $priceBrutto,
        public int $quantity,
    ){
    }
}
