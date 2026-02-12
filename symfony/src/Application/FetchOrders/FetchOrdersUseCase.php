<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use App\Application\IdProvider;
use App\Application\MessageBus;

final readonly class FetchOrdersUseCase
{
    public function __construct(
        private IdProvider $idProvider,
        private MessageBus $messageBus,
        private GetOrdersResultsRepository $ordersResultsRepository
    ) {
    }

    public function __invoke(FetchOrdersInput $input): ?array
    {
        $command = new FetchOrdersCommand(
            $this->idProvider->generate(),
            $input->source
        );

        $this->messageBus->dispatch($command);

        // It's sync, so no need to delay yet
        $orders = $this->ordersResultsRepository->find($command->id);
        $this->ordersResultsRepository->delete($command->id);

        return $orders;
    }
}
