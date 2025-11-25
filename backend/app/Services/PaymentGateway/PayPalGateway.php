<?php

namespace App\Services\PaymentGateway;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Log;

class PayPalGateway implements GatewayInterface
{
    protected string $baseUrl;
    protected string $clientId;
    protected string $clientSecret;

    public function __construct()
    {
        $this->clientId = config('services.paypal.client_id');
        $this->clientSecret = config('services.paypal.client_secret');
        $this->baseUrl = config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    protected function getAccessToken(): string
    {
        $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
            ->asForm()
            ->post("{$this->baseUrl}/v1/oauth2/token", [
                'grant_type' => 'client_credentials'
            ]);
            $data=$response->json();
             if (!isset($data['access_token'])) {
        throw new \Exception('Failed to get PayPal access token.');
    }


        return $response['access_token'];
    }

    public function createOrder(float $amount): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/v2/checkout/orders", [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => number_format($amount, 2, '.', '')
                    ]
                ]],
                'application_context' => [
                    'return_url' => config('app.url') . '/payment/success',
                    'cancel_url' => config('app.url') . '/payment/cancel'
                ]
            ]);
               $data = $response->json();

    if (!isset($data['id']) || !isset($data['links'])) {
        throw new \Exception('Failed to create PayPal order. Check credentials or currency.');
    }

    return [
        'id' => $data['id'],
        'links' => $data['links'],
    ];


    }

    public function captureOrder(string $orderId): array
    {
        $token = $this->getAccessToken();

    $response = Http::withToken($token)->withBody('', 'application/json')
    ->post("{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture");

    return $response->json();
    }

    public function getGatewayName(): string
    {
        return 'paypal';
    }
}
