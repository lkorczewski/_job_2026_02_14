<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

use App\Domain\Order\OrderProduct;

final class DefaultOrderProductMapper implements OrderProductMapper
{
    public function map(array $orderProduct): OrderProduct
    {
        return new OrderProduct(
            name: $orderProduct['name'],
            priceBrutto: $orderProduct['price_brutto'],
            quantity: $orderProduct['quantity'],
        );
    }
}
