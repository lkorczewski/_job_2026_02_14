<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Bus;

use App\Application\FetchOrders\FetchOrdersCommand;
use App\Application\FetchOrders\FetchOrdersProcessor;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class FetchOrderHandler
{
    public function __construct(private FetchOrdersProcessor $fetchOrdersProcessor)
    {
    }

    public function __invoke(FetchOrdersCommand $command): array
    {
        return $this->fetchOrdersProcessor->__invoke($command);
    }
}
