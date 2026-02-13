<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory;

use App\Domain\Order\GetOrdersResult;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class InMemoryGetOrdersResultsRepositoryTest extends TestCase
{
    private InMemoryGetOrdersResultsRepository $repository;

    protected function setUp(): void
    {
        $this->repository = new InMemoryGetOrdersResultsRepository();
    }

    public function testFindingWhenMissing(): void
    {
        self::assertNull($this->repository->find('missing-key'));
    }

    public function testSavingAndFinding(): void
    {
        $this->repository->save('key-1', GetOrdersResult::createSuccess([
            'orders' => [
                ['order_id' => 1],
                ['order_id' => 2],
            ],
        ]));

        self::assertEquals(
            GetOrdersResult::createSuccess([
                'orders' => [
                    ['order_id' => 1],
                    ['order_id' => 2],
                ],
            ]),
            $this->repository->find('key-1')
        );
    }

    public function testSavingWhenOverwriting(): void
    {
        $this->repository->save('key-1', GetOrdersResult::createSuccess(['orders' => [['order_id' => 1]]]));

        self::assertEquals(
            GetOrdersResult::createSuccess(['orders' => [['order_id' => 1]]]),
            $this->repository->find('key-1'),
        );

        $this->repository->save('key-1', GetOrdersResult::createSuccess(['orders' => [['order_id' => 2]]]));

        self::assertEquals(
            GetOrdersResult::createSuccess(['orders' => [['order_id' => 2]]]),
            $this->repository->find('key-1'),
        );
    }

    public function testDeleting(): void
    {
        $this->repository->save('key-1', GetOrdersResult::createSuccess(['orders' => [['order_id' => 1]]]));

        self::assertEquals(
            GetOrdersResult::createSuccess(['orders' => [['order_id' => 1]]]),
            $this->repository->find('key-1'),
        );

        $this->repository->delete('key-1');

        self::assertNull($this->repository->find('key-1'));
    }
}
