<?php

namespace App\Infrastructure\Base;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class GetOrdersTest extends KernelTestCase
{
    private GetOrders $getOrders;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->getOrders = self::getContainer()->get(GetOrders::class);
    }

    public function testGetOrders()
    {
        $this->getOrders->execute();
    }
}
