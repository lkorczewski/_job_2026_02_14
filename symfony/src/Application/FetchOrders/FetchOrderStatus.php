<?php

declare(strict_types=1);

namespace App\Application\FetchOrders;

enum FetchOrderStatus: string
{
    case SUCCESS = 'success';
    case ERROR = 'error';
}
