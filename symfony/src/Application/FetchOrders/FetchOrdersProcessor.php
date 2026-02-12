<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use App\Infrastructure\Base\GetOrders;

final readonly class FetchOrdersProcessor
{
    public function __construct(
        private GetOrders $getOrders,
        private GetOrdersResultsRepository $ordersResultsRepository,
    ) {
    }

    public function __invoke(FetchOrdersCommand $command): array
    {
        $orders = $this->getOrders->execute();

        $this->ordersResultsRepository->save($command->id, $orders);

        return $orders;
    }
}
