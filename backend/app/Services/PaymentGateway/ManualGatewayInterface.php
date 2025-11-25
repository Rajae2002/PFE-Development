<?php

namespace App\Services\PaymentGateway;

interface ManualGatewayInterface
{
    public function validateTransfer(array $data): array;
    public function getGatewayName(): string;
}
