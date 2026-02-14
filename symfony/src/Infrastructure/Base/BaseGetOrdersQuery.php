<?php

declare(strict_types=1);

namespace App\Infrastructure\Base;

use App\Domain\Order\GetOrdersQuery;
use App\Domain\Order\GetOrdersResult;
use App\Infrastructure\HttpClientException;

final readonly class BaseGetOrdersQuery implements GetOrdersQuery
{
    public function __construct(
        private Connector $connector,
        private OrderMapper $orderMapper,
    ) {
    }

    public function execute(?string $source = null): GetOrdersResult
    {
        $parameters = $source !== null ? ['filter_order_source' => $source] : [];

        // Pagination ignored for the sake of simplicity
        try {
            $response = $this->connector->call('getOrders', $parameters);
        } catch (HttpClientException $exception) {
            return GetOrdersResult::createError(
                message: $exception->getMessage(),
                exception: $exception,
            );
        }

        if (!isset($response['status'])) {
            return GetOrdersResult::createError(
                message: 'Malformed response: no `status` field.',
                response: $response,
            );
        }

        if (!is_string($response['status'])) {
            return GetOrdersResult::createError(
                message: 'Malformed response: invalid type of `status` field.',
                response: $response,
            );
        }

        if (!in_array($response['status'], ['SUCCESS', 'ERROR'])) {
            return GetOrdersResult::createError(
                message: 'Malformed response: invalid value in `status` field.',
                response: $response,
            );
        }

        if ($response['status'] === 'ERROR') {
            return GetOrdersResult::createError(
                message: 'API error response: ' . ($response['error_message'] ?? '-'),
                response: $response,
            );
        }

        if (!isset($response['orders'])) {
            return GetOrdersResult::createError(
                message: 'Malformed response: no `orders` field.',
                response: $response,
            );
        }

        if (!is_array($response['orders'])) {
            return GetOrdersResult::createError(
                message: 'Malformed response: invalid type of `orders` field.',
                response: $response,
            );
        }

        return GetOrdersResult::createSuccess(
            orders: array_map(
                fn(array $rawOrder) => $this->orderMapper->map($rawOrder),
                $response['orders']
            )
        );
    }
}
