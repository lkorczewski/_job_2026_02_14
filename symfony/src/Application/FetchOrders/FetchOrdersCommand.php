<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

final readonly class FetchOrdersCommand
{
    public function __construct(public ?string $source = null)
    {
    }
}
