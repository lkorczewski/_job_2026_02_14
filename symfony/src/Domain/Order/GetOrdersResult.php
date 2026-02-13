<?php

declare(strict_types=1);

namespace App\Domain\Order;

final readonly class GetOrdersResult
{
    public function __construct(
        public GetOrdersStatus $status,
        public array $orders = [],
        public string $message = '',
    ) {
    }

    public static function createSuccess(array $orders): self
    {
        return new self(
            status: GetOrdersStatus::SUCCESS,
            orders: $orders,
        );
    }

    public static function createError(string $message): self
    {
        return new self(
            status: GetOrdersStatus::ERROR,
            message: $message,
        );
    }
}
