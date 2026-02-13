<?php

namespace App\Domain\Order;

interface GetOrdersQuery
{
    public function execute(?string $source = null): GetOrdersResult;
}
