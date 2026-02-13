<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use App\Infrastructure\Base\GetOrdersQuery;

final readonly class FetchOrdersProcessor
{
    public function __construct(
        private GetOrdersQuery $getOrdersQuery,
        private GetOrdersResultsRepository $ordersResultsRepository,
    ) {
    }

    public function __invoke(FetchOrdersCommand $command): array
    {
        $orders = $this->getOrdersQuery->execute($command->source);

        $this->ordersResultsRepository->save($command->id, $orders);

        return $orders;
    }
}
