<?php

declare(strict_types=1);

namespace App\Domain\Order;

final readonly class OrderProduct
{
    public function __construct(
        public string $name,
        public int $priceBrutto,
        public int $quantity,
    ){
    }
}
