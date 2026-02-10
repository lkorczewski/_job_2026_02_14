<?php

namespace App\Application\FetchOrders;

use App\Application\MessageBus;

readonly class FetchOrdersUseCase
{
    public function __construct(private MessageBus $messageBus)
    {
    }

    public function __invoke(FetchOrdersCommand $message): void
    {
        $this->messageBus->dispatch($message);
    }
}
