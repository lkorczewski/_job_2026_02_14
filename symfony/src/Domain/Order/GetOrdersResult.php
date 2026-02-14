<?php

declare(strict_types=1);

namespace App\Domain\Order;

use Exception;

final readonly class GetOrdersResult
{
    public function __construct(
        public GetOrdersStatus $status,
        public array $orders = [],
        public string $message = '',
        public ?Exception $exception = null,
        public ?array $response = null,
    ) {
    }

    public static function createSuccess(array $orders): self
    {
        return new self(
            status: GetOrdersStatus::SUCCESS,
            orders: $orders,
        );
    }

    public static function createError(
        string $message,
        ?Exception $exception = null,
        ?array $response = null
    ): self {
        return new self(
            status: GetOrdersStatus::ERROR,
            message: $message,
            exception: $exception,
            response: $response,
        );
    }
}
