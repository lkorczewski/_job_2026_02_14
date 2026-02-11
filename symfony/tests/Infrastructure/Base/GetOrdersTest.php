<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

use App\Domain\Order\Order;
use App\Domain\Order\OrderProduct;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

#[Group('integration')]
final class GetOrdersTest extends KernelTestCase
{
    private GetOrders $getOrders;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->getOrders = self::getContainer()->get(GetOrders::class);
    }

    public function testGetOrders(): void
    {
        $orders = $this->getOrders->execute();

        self::assertCount(1, $orders);
        self::assertEquals(
            [new Order(
                orderId: 30755032,
                orderSource: 'personal',
                products:[
                    new OrderProduct(
                        name: 'Produkt testowy',
                        priceBrutto: 10,
                        quantity: 1
                    )
                ]
            )],
            $orders
        );
    }
}
