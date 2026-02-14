<?php

namespace App\Infrastructure\Base;

use App\Domain\Order\OrderProduct;

interface OrderProductMapper
{
    public function map(array $orderProduct): OrderProduct;
}
