<?php

declare(strict_types=1);

namespace App\Presentation\Commands;

use App\Application\FetchOrders\FetchOrdersCommand;
use App\Application\FetchOrders\FetchOrdersUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'base:get_orders')]
final readonly class GetOrdersCommand
{
    public function __construct(
        private FetchOrdersUseCase $useCase
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
    ): int {
        $response = $this->useCase->__invoke(new FetchOrdersCommand());

        $io->writeln('Get orders');
        $io->writeln(json_encode($response, JSON_PRETTY_PRINT));

        return Command::SUCCESS;
    }
}
