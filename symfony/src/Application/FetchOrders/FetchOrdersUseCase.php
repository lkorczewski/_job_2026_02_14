<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use App\Application\IdProvider;
use App\Application\MessageBus;
use App\Domain\Order\GetOrdersResultsRepository;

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

        // The result could be passed by Stamp, so it's YAGNI
        // But the code shouldn't know here whether we're sync or async
        $result = $this->ordersResultsRepository->find($command->id);
        $this->ordersResultsRepository->delete($command->id);

        return $result->orders;
    }
}
