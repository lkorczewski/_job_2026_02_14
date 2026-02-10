<?php

namespace App\Application;

interface MessageBus
{
    public function dispatch(object $message): void;
}
