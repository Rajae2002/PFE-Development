<?php

namespace App\Services\PaymentGateway;

interface GatewayInterface
{
    public function createOrder(float $amount): array;
    public function captureOrder(string $orderId): array;
    public function getGatewayName(): string;
}
