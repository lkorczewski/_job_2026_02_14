<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Base;

use App\Domain\Order\GetOrdersResult;
use App\Domain\Order\Order;
use App\Infrastructure\Base\BaseGetOrdersQuery;
use App\Infrastructure\Base\Connector;
use App\Infrastructure\Base\OrderMapper;
use App\Infrastructure\HttpClientException;
use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class BaseGetOrdersQueryTest extends TestCase
{
    private Connector & MockObject $connector;
    private OrderMapper & MockObject $orderMapper;
    private BaseGetOrdersQuery $query;

    protected function setUp(): void
    {
        $this->connector = $this->createMock(Connector::class);
        $this->orderMapper = $this->createMock(OrderMapper::class);
        $this->query = new BaseGetOrdersQuery($this->connector, $this->orderMapper);
    }

    public function testSuccessfulResponse(): void
    {
        $rawOrders = [
            ['order_id' => 1, 'order_source' => 'allegro', 'products' => []],
            ['order_id' => 2, 'order_source' => 'empik', 'products' => []],
        ];

        $mappedOrders = [
            new Order(1, 'allegro', []),
            new Order(2, 'empik', []),
        ];

        $this->connector->expects($this->once())
            ->method('call')
            ->with('getOrders', [])
            ->willReturn([
                'status' => 'SUCCESS',
                'orders' => $rawOrders,
            ]);

        $this->orderMapper->expects($this->exactly(2))
            ->method('map')
            ->willReturnOnConsecutiveCalls($mappedOrders[0], $mappedOrders[1]);

        $result = $this->query->execute();

        self::assertEquals(GetOrdersResult::createSuccess($mappedOrders), $result);
    }

    public function testItPassesSourceFilter(): void
    {
        $this->connector->expects($this->once())
            ->method('call')
            ->with('getOrders', ['filter_order_source' => 'allegro'])
            ->willReturn([
                'status' => 'SUCCESS',
                'orders' => [],
            ]);

        $this->orderMapper->expects($this->never())->method('map');

        $result = $this->query->execute('allegro');

        self::assertEquals(GetOrdersResult::createSuccess([]), $result);
    }

    public function testReturningErrorWhenConnectorThrowsException(): void
    {
        $exception = new HttpClientException('Idle timeout reached');

        $this->connector->expects($this->once())
            ->method('call')
            ->with('getOrders', [])
            ->willThrowException($exception);

        $this->orderMapper->expects($this->never())->method('map');

        $result = $this->query->execute();

        self::assertEquals(
            GetOrdersResult::createError(
                message: 'Idle timeout reached',
                exception: $exception,
            ),
            $result
        );
    }

    #[DataProvider('invalidResponseProvider')]
    public function testReturningErrorForInvalidResponse(array $response, string $expectedMessage): void
    {
        $this->connector->expects($this->once())
            ->method('call')
            ->willReturn($response);

        $this->orderMapper->expects($this->never())->method('map');

        $result = $this->query->execute();

        self::assertEquals(
            GetOrdersResult::createError(
                message: $expectedMessage,
                response: $response,
            ),
            $result
        );
    }

    public static function invalidResponseProvider(): Generator
    {
        yield 'missing status' => [
            'response' => [],
            'expectedMessage' => 'Malformed response: no `status` field.',
        ];

        yield 'invalid status type' => [
            'response' => ['status' => 123],
            'expectedMessage' => 'Malformed response: invalid type of `status` field.',
        ];

        yield 'unsupported status value' => [
            'response' => ['status' => 'PENDING'],
            'expectedMessage' => 'Malformed response: invalid value in `status` field.',
        ];

        yield 'error response' => [
            'response' => ['status' => 'ERROR', 'error_message' => 'Remote API error'],
            'expectedMessage' => 'API error response: Remote API error',
        ];

        yield 'missing orders on success' => [
            'response' => ['status' => 'SUCCESS'],
            'expectedMessage' => 'Malformed response: no `orders` field.',
        ];

        yield 'invalid orders type on success' => [
            'response' => ['status' => 'SUCCESS', 'orders' => 'not-an-array'],
            'expectedMessage' => 'Malformed response: invalid type of `orders` field.',
        ];
    }
}
