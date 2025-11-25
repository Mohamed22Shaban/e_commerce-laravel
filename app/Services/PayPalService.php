<?php

namespace App\Services;

use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;

class PayPalService
{
    protected $client;

    public function __construct()
    {
        $environment = config('paypal.mode') === 'sandbox'
            ? new SandboxEnvironment(config('paypal.client_id'), config('paypal.client_secret'))
            : new ProductionEnvironment(config('paypal.client_id'), config('paypal.client_secret'));

        $this->client = new PayPalHttpClient($environment);
    }

    public function createOrder($amount)
    {
        $request = new OrdersCreateRequest();
        $request->prefer('return=representation');

        $request->body = [
            "intent" => "CAPTURE",
            "purchase_units" => [[
                "amount" => [
                    "currency_code" => config('paypal.currency'),
                    "value" => $amount
                ]
            ]],
            "application_context" => [
                "cancel_url" => config('paypal.cancel_url'),
                "return_url" => config('paypal.return_url')  // ✅ تم تصحيح الاقتباس
            ]
        ];

        return $this->client->execute($request);
    }

    public function captureOrder($orderId)
    {
        $request = new OrdersCaptureRequest($orderId);
        return $this->client->execute($request);
    }
}
