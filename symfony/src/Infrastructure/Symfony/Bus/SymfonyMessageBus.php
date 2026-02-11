<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Bus;

use App\Application\MessageBus;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class SymfonyMessageBus implements MessageBus
{
    public function __construct(private MessageBusInterface $bus)
    {
    }

    public function dispatch(object $message): void
    {
        $this->bus->dispatch($message);
    }
}
