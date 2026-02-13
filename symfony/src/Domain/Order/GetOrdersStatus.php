<?php

declare(strict_types=1);

namespace App\Domain\Order;

enum GetOrdersStatus: string
{
    case SUCCESS = 'success';
    case ERROR = 'error';
}
