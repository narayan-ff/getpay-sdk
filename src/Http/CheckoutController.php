<?php

namespace Sanzgrapher\GetPay\Http;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Sanzgrapher\GetPay\CheckoutIntegration;
use Sanzgrapher\GetPay\GetPayConfig;
use Sanzgrapher\GetPay\GetPay;
use Sanzgrapher\GetPay\TokenValidator;

class CheckoutController
{
    public function __construct(private CheckoutIntegration $integration) {}

    public function page(Request $request, string $checkout, GetPayConfig $config): View
    {
        return view(config('getpay.checkout_view'), $this->integration->checkout($request, $checkout) + [
            'checkoutLibraryUrl' => $config->checkoutLibraryUrl,
        ]);
    }

    public function callback(Request $request, TokenValidator $validator, GetPay $getPay): mixed
    {
        $token = $request->input('token');
        $transactionId = is_string($token) ? $validator->transactionId($token) : null;
        abort_unless($transactionId, 403);

        return $getPay->settle($transactionId, $request->routeIs(config('getpay.success_route')));
    }
}
