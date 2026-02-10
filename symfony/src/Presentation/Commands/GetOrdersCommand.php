<?php

declare(strict_types=1);

namespace App\Presentation\Commands;

use App\Application\FetchOrders\FetchOrdersCommand;
// use App\Infrastructure\Base\GetOrders;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

#[AsCommand(name: 'base:get_orders')]
readonly class GetOrdersCommand
{
    public function __construct(
        private MessageBusInterface $messageBus,
        LoggerInterface $logger,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
    ): int {
        $response = $this->messageBus->dispatch(new FetchOrdersCommand())->last(HandledStamp::class)?->getResult();
        // $response = $this->getOrders->execute();

        $io->writeln('Get orders');
        $io->writeln(json_encode($response, JSON_PRETTY_PRINT));

        return Command::SUCCESS;
    }
}
