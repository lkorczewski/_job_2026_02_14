<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use App\Domain\Order\GetOrdersQuery;
use App\Domain\Order\GetOrdersResult;
use App\Domain\Order\GetOrdersResultsRepository;

final readonly class FetchOrdersProcessor
{
    public function __construct(
        private GetOrdersQuery $getOrdersQuery,
        private GetOrdersResultsRepository $getOrdersResultsRepository,
    ) {
    }

    public function __invoke(FetchOrdersCommand $command): GetOrdersResult
    {
        $getOrdersResults = $this->getOrdersQuery->execute($command->source);

        $this->getOrdersResultsRepository->save($command->id, $getOrdersResults);

        return $getOrdersResults;
    }
}
