<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

use App\Domain\Order\Order;
use App\Domain\Order\OrderProduct;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class OrderMapperTest extends TestCase
{
    private DefaultOrderMapper $orderMapper;

    protected function setUp(): void
    {
        $this->orderMapper = new DefaultOrderMapper(new DefaultOrderProductMapper());
    }

    // There should be much more cases here
    // But the mapper itself should handle better much more cases

    public function testMappingOrderWithoutProducts(): void
    {
        $orderData = [
            'order_id' => 1,
            'order_source' => 'personal',
            'products' => [],
        ];

        $order = new Order(
            orderId: 1,
            orderSource: 'personal',
            products: [],
        );

        self::assertEquals(
            $order,
            $this->orderMapper->map($orderData),
        );
    }

    public function testMappingOrderWithProducts(): void
    {
        $orderData = [
            'order_id' => 1,
            'order_source' => 'personal',
            'products' => [
                [
                    'name' => 'Product 1',
                    'price_brutto' => 100,
                    'quantity' => 1,
                ],
                [
                    'name' => 'Product 2',
                    'price_brutto' => 200,
                    'quantity' => 2,
                ],
            ],
        ];

        $order = new Order(
            orderId: 1,
            orderSource: 'personal',
            products: [
                new OrderProduct(
                    name: 'Product 1',
                    priceBrutto: 100,
                    quantity: 1,
                ),
                new OrderProduct(
                    name: 'Product 2',
                    priceBrutto: 200,
                    quantity: 2,
                ),
            ]
        );

        self::assertEquals(
            $order,
            $this->orderMapper->map($orderData),
        );
    }
}
