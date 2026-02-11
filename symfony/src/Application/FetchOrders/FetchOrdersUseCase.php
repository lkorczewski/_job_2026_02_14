<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use App\Application\MessageBus;

readonly class FetchOrdersUseCase
{
    public function __construct(
        private MessageBus $messageBus,
        private GetOrdersResultsRepository $ordersResultsRepository
    ) {
    }

    public function __invoke(FetchOrdersCommand $message): void
    {
        $this->messageBus->dispatch($message);

        // It's sync, so no need to delay yet
        $this->ordersResultsRepository->find('key');
        $this->ordersResultsRepository->delete('key');
    }
}
