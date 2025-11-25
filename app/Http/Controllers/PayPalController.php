<?php

namespace App\Http\Controllers;

use App\Services\PayPalService;

class PayPalController extends Controller
{
    public function pay(PayPalService $paypal)
    {
        $amount = 100; // قيمة الدفع - هنا ثابته لكن لاحقًا ستأخذها من السلة

        $order = $paypal->createOrder($amount);

        foreach ($order->result->links as $link) {
            if ($link->rel === 'approve') {
                return redirect()->away($link->href);
            }
        }

        return redirect()->back()->with('error', 'PayPal is not working!');
    }

    public function success(PayPalService $paypal)
    {
        $orderId = request('token');
        $result = $paypal->captureOrder($orderId);

        return "Payment Success! Transaction ID: " . $result->result->id;
    }

    public function cancel()
    {
        return "Payment Cancelled!";
    }
}
