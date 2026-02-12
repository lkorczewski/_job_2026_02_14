<?php

namespace App\Application;

interface IdProvider
{
    public function generate(): string;
}
