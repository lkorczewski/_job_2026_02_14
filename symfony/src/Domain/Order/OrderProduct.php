<?php

declare(strict_types=1);

namespace App\Domain\Order;

readonly class OrderProduct
{
    public function __construct(
        public string $name,
        public int $priceBrutto,
        public int $quantity,
    ){
    }
}
