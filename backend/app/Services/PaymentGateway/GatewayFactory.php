<?php

namespace App\Services\PaymentGateway;

class GatewayFactory
{
    public static function make(string $provider): GatewayInterface
    {
        return match (strtolower($provider)) {
            'paypal' => new PayPalGateway(),
            default  => throw new \InvalidArgumentException("Unsupported gateway: $provider"),
        };
    }
}
