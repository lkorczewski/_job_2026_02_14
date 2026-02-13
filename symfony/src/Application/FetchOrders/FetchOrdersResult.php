<?php

namespace App\Application\FetchOrders;

use App\Domain\Order\GetOrdersResult;
use App\Domain\Order\GetOrdersStatus;

class FetchOrdersResult
{
    public function __construct(
        public FetchOrderStatus $status,
        public array $orders = [],
        public string $message = '',
    ) {
    }

    public static function fromGetOrdersResult(GetOrdersResult $getOrdersResult): self
    {
        return new self(
            status: match ($getOrdersResult->status) {
                GetOrdersStatus::SUCCESS => FetchOrderStatus::SUCCESS,
                GetOrdersStatus::ERROR => FetchOrderStatus::ERROR,
            },
            orders: $getOrdersResult->orders,
            message: $getOrdersResult->message,
        );
    }

    public static function createSuccess(array $orders): self
    {
        return new self(
            status: FetchOrderStatus::SUCCESS,
            orders: $orders,
        );
    }

    public static function createError(string $message): self
    {
        return new self(
            status: FetchOrderStatus::ERROR,
            message: $message,
        );
    }
}
