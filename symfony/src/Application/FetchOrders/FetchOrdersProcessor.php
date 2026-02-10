<?php

namespace App\Application\FetchOrders;

use App\Infrastructure\Base\GetOrders;

readonly class FetchOrdersProcessor
{
    public function __construct(private GetOrders $getOrders)
    {
    }

    public function __invoke(FetchOrdersCommand $message): array
    {
        return $this->getOrders->execute();
    }
}
