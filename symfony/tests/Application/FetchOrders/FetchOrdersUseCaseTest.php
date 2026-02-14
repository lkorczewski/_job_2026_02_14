<?php

declare(strict_types=1);

namespace App\Tests\Application\FetchOrders;

use App\Application\FetchOrders\FetchOrdersInput;
use App\Application\FetchOrders\FetchOrdersResult;
use App\Application\FetchOrders\FetchOrdersUseCase;
use App\Domain\Order\Order;
use App\Domain\Order\OrderProduct;
use App\Infrastructure\HttpClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\MockObject\Stub;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

#[Group('integration')]
final class FetchOrdersUseCaseTest extends KernelTestCase
{
    private HttpClient & Stub $client;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->client = self::createStub(HttpClient::class);
        self::getContainer()->set(HttpClient::class, $this->client);
    }

    #[DataProvider('fetchOrdersInputProvider')]
    public function testGetOrdersMapsResponseFromClient(FetchOrdersInput $input, string $orderSource): void
    {
        $this->client->method('post')->willReturn([
            'status' => 'SUCCESS',
            'orders' => [
                [
                    'order_id' => 30755032,
                    'shop_order_id' => 0,
                    'external_order_id' => '',
                    'order_source' => $orderSource,
                    'order_source_id' => 0,
                    'order_source_info' => '-',
                    'order_status_id' => 418644,
                    'confirmed' => true,
                    'date_confirmed' => 1770648239,
                    'date_add' => 1770496156,
                    'date_in_status' => 1770496156,
                    'user_login' => '',
                    'phone' => '',
                    'email' => '',
                    'user_comments' => '',
                    'admin_comments' => '',
                    'currency' => 'PLN',
                    'payment_method' => '',
                    'payment_method_cod' => '0',
                    'payment_done' => 0,
                    'delivery_method_id' => 0,
                    'delivery_method' => '',
                    'delivery_price' => 0,
                    'delivery_package_module' => '',
                    'delivery_package_nr' => '',
                    'delivery_fullname' => '',
                    'delivery_company' => '',
                    'delivery_address' => '',
                    'delivery_city' => '',
                    'delivery_state' => '',
                    'delivery_postcode' => '',
                    'delivery_country_code' => '',
                    'delivery_point_id' => '',
                    'delivery_point_name' => '',
                    'delivery_point_address' => '',
                    'delivery_point_postcode' => '',
                    'delivery_point_city' => '',
                    'invoice_fullname' => '',
                    'invoice_company' => '',
                    'invoice_nip' => '',
                    'invoice_address' => '',
                    'invoice_city' => '',
                    'invoice_state' => '',
                    'invoice_postcode' => '',
                    'invoice_country_code' => '',
                    'want_invoice' => '0',
                    'extra_field_1' => '',
                    'extra_field_2' => '',
                    'order_page' => 'https://orders-f.baselinker.com/30755032/fbz975o5l4/',
                    'pick_state' => 0,
                    'pack_state' => 0,
                    'delivery_country' => '',
                    'invoice_country' => '',
                    'products' => [
                        [
                            'storage' => 'shop',
                            'storage_id' => 0,
                            'order_product_id' => 50879631,
                            'product_id' => '',
                            'variant_id' => '',
                            'name' => 'Produkt testowy 1',
                            'attributes' => '',
                            'sku' => '',
                            'ean' => '',
                            'location' => '',
                            'warehouse_id' => 126017,
                            'auction_id' => '',
                            'price_brutto' => 10,
                            'tax_rate' => 23,
                            'quantity' => 1,
                            'weight' => 0,
                            'bundle_id' => 0,
                        ],
                        [
                            'storage' => 'shop',
                            'storage_id' => 0,
                            'order_product_id' => 50879632,
                            'product_id' => '',
                            'variant_id' => '',
                            'name' => 'Produkt testowy 2',
                            'attributes' => '',
                            'sku' => '',
                            'ean' => '',
                            'location' => '',
                            'warehouse_id' => 126017,
                            'auction_id' => '',
                            'price_brutto' => 20,
                            'tax_rate' => 23,
                            'quantity' => 2,
                            'weight' => 0,
                            'bundle_id' => 0,
                        ],
                    ],
                ],
                [
                    'order_id' => 30755033,
                    'shop_order_id' => 0,
                    'external_order_id' => '',
                    'order_source' => $orderSource,
                    'order_source_id' => 0,
                    'order_source_info' => '-',
                    'order_status_id' => 418644,
                    'confirmed' => true,
                    'date_confirmed' => 1770648239,
                    'date_add' => 1770496156,
                    'date_in_status' => 1770496156,
                    'user_login' => '',
                    'phone' => '',
                    'email' => '',
                    'user_comments' => '',
                    'admin_comments' => '',
                    'currency' => 'PLN',
                    'payment_method' => '',
                    'payment_method_cod' => '0',
                    'payment_done' => 0,
                    'delivery_method_id' => 0,
                    'delivery_method' => '',
                    'delivery_price' => 0,
                    'delivery_package_module' => '',
                    'delivery_package_nr' => '',
                    'delivery_fullname' => '',
                    'delivery_company' => '',
                    'delivery_address' => '',
                    'delivery_city' => '',
                    'delivery_state' => '',
                    'delivery_postcode' => '',
                    'delivery_country_code' => '',
                    'delivery_point_id' => '',
                    'delivery_point_name' => '',
                    'delivery_point_address' => '',
                    'delivery_point_postcode' => '',
                    'delivery_point_city' => '',
                    'invoice_fullname' => '',
                    'invoice_company' => '',
                    'invoice_nip' => '',
                    'invoice_address' => '',
                    'invoice_city' => '',
                    'invoice_state' => '',
                    'invoice_postcode' => '',
                    'invoice_country_code' => '',
                    'want_invoice' => '0',
                    'extra_field_1' => '',
                    'extra_field_2' => '',
                    'order_page' => 'https://orders-f.baselinker.com/30755032/fbz975o5l4/',
                    'pick_state' => 0,
                    'pack_state' => 0,
                    'delivery_country' => '',
                    'invoice_country' => '',
                    'products' => [
                        [
                            'storage' => 'shop',
                            'storage_id' => 0,
                            'order_product_id' => 50879631,
                            'product_id' => '',
                            'variant_id' => '',
                            'name' => 'Produkt testowy 1',
                            'attributes' => '',
                            'sku' => '',
                            'ean' => '',
                            'location' => '',
                            'warehouse_id' => 126017,
                            'auction_id' => '',
                            'price_brutto' => 10,
                            'tax_rate' => 23,
                            'quantity' => 1,
                            'weight' => 0,
                            'bundle_id' => 0,
                        ],
                    ],
                ],
            ],
        ]);

        self::assertEquals(
            FetchOrdersResult::createSuccess([
                new Order(
                    orderId: 30755032,
                    orderSource: $orderSource,
                    products: [
                        new OrderProduct(
                            name: 'Produkt testowy 1',
                            priceBrutto: 10,
                            quantity: 1,
                        ),
                        new OrderProduct(
                            name: 'Produkt testowy 2',
                            priceBrutto: 20,
                            quantity: 2,
                        )
                    ]
                ),
                new Order(
                    orderId: 30755033,
                    orderSource: $orderSource,
                    products: [
                        new OrderProduct(
                            name: 'Produkt testowy 1',
                            priceBrutto: 10,
                            quantity: 1,
                        ),
                    ]
                )
            ]),
            (self::getContainer()->get(FetchOrdersUseCase::class))($input)
        );
    }

    public static function fetchOrdersInputProvider(): iterable
    {
        yield 'empty input' => [
            new FetchOrdersInput(),
            'personal',
        ];
        yield 'source allegro' => [
            new FetchOrdersInput('allegro'),
            'allegro',
        ];
        yield 'source empik' => [
            new FetchOrdersInput('empik'),
            'empik',
        ];
    }

    public function testRemoteError(): void
    {
        $this->client->method('post')->willReturn([
            'status' => 'ERROR',
            'error_code' => 'ERROR_BAD_ORDER_SOURCE',
            'error_message' => 'Order source does not exist.',
        ]);

        self::assertEquals(
            FetchOrdersResult::createError('API error response: Order source does not exist.'),
            self::getContainer()->get(FetchOrdersUseCase::class)->__invoke(new FetchOrdersInput(source: 'emag'))
        );
    }
}
