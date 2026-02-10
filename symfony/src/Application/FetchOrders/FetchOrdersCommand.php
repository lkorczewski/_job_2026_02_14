<?php

namespace App\Application\FetchOrders;

readonly class FetchOrdersCommand
{
    public function __construct(public ?string $source = null)
    {
    }
}
