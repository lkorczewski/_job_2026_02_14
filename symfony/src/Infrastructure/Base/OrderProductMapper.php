<?php

namespace App\Infrastructure\Base;

use App\Domain\Order\OrderProduct;

class OrderProductMapper
{
    public function map($orderProduct)
    {
        return new OrderProduct(
            name: $orderProduct['name'],
            priceBrutto: $orderProduct['price_brutto'],
            quantity: $orderProduct['quantity'],
        );
    }
}
