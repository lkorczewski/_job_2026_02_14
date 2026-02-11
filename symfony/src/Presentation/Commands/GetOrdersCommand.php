<?php

declare(strict_types=1);

namespace App\Presentation\Commands;

use App\Infrastructure\Base\GetOrders;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'base:get_orders')]
readonly class GetOrdersCommand
{
    public function __construct(
        private GetOrders $getOrders
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
    ): int {
        $response = $this->getOrders->execute();

        $io->writeln('Get orders');
        $io->writeln(json_encode($response, JSON_PRETTY_PRINT));

        return Command::SUCCESS;
    }
}
