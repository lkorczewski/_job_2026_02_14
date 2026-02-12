<?php

namespace App\Application\FetchOrders;

final readonly class FetchOrdersInput
{
    public function __construct(
        public ?string $source = null
    ) {
    }
}
