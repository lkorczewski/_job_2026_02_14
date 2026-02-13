<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use App\Application\IdProvider;
use App\Application\MessageBus;
use App\Domain\Order\GetOrdersResult;
use App\Domain\Order\GetOrdersResultsRepository;
use App\Domain\Order\GetOrdersStatus;

final readonly class FetchOrdersUseCase
{
    public function __construct(
        private IdProvider $idProvider,
        private MessageBus $messageBus,
        private GetOrdersResultsRepository $ordersResultsRepository,
    ) {
    }

    public function __invoke(FetchOrdersInput $input, int $timeoutMs = 0, int $intervalMs = 0): FetchOrdersResult
    {
        $command = new FetchOrdersCommand(
            $this->idProvider->generate(),
            $input->source
        );

        $this->messageBus->dispatch($command);

        // The result could be passed by Stamp, so it's a bit YAGNI
        // But the code here shouldn't know whether we're using sync or async
        $result = $this->waitForResult($command->id, $timeoutMs, $intervalMs);

        if ($result === null) {
            return FetchOrdersResult::createError('Timeout waiting for async result.');
        }

        return FetchOrdersResult::fromGetOrdersResult($result);
    }

    private function waitForResult(string $id, int $timeoutMs, int $intervalMs): ?GetOrdersResult
    {
        $deadline = microtime(true) + $timeoutMs / 1000;

        do {
            $result = $this->ordersResultsRepository->find($id);
            if ($result instanceof GetOrdersResult) {
                $this->ordersResultsRepository->delete($id);
                return $result;
            } else {
                usleep($intervalMs * 1000);
            }
        } while (microtime(true) < $deadline);

        return null;
    }
}
