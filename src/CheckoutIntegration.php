<?php

namespace Sanzgrapher\GetPay;

use Closure;
use Illuminate\Http\Request;

interface CheckoutIntegration
{
    /** @return array{checkoutOptions: array<string, mixed>} */
    public function checkout(Request $request, string $checkout): array;

    /**
     * Resolve expected payment details from your application's persisted order.
     *
     * @return array{amount: int, currency: string, complete: Closure(string, array, ?bool): mixed}
     */
    public function payment(string $clientReference): array;
}
