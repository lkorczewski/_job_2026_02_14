<?php

namespace App\Infrastructure\Base;

use App\Domain\Order\Order;

interface OrderMapper
{
    public function map(array $order): Order;
}
