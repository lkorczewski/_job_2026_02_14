<?php

declare(strict_types = 1);

namespace App\Infrastructure\Base;

readonly class GetOrders
{
    public function __construct(
        private Connector $connector,
    ) {
    }

    public function execute(): array
    {
        return $this->connector->call('getOrders')['orders'];
    }
}
