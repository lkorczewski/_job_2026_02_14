<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

use Symfony\Component\Uid\Uuid;

final readonly class FetchOrdersCommand
{
    public function __construct(
        public string $id,
        public ?string $source = null
    ) {
    }
}
