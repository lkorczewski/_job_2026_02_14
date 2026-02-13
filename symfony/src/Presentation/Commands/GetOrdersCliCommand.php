<?php

declare(strict_types=1);

namespace App\Presentation\Commands;

use App\Application\FetchOrders\FetchOrdersInput;
use App\Application\FetchOrders\FetchOrderStatus;
use App\Application\FetchOrders\FetchOrdersUseCase;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'base:get_orders')]
final readonly class GetOrdersCliCommand
{
    public function __construct(
        private FetchOrdersUseCase $useCase,
        private int $timeoutMs,
        private int $intervalMs,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument] ?string $source = null
    ): int {
        $io->writeln('Fetching orders...');

        $response = $this->useCase->__invoke(new FetchOrdersInput($source), $this->timeoutMs, $this->intervalMs);

        if ($response->status === FetchOrderStatus::ERROR) {
            $io->info('General error: ' . $response->message);
            return Command::SUCCESS;
        }

        $io->writeln('Orders:');
        $io->writeln(json_encode($response->orders, JSON_PRETTY_PRINT));

        return Command::SUCCESS;
    }
}
