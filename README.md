# GetPay SDK for Laravel

The package provides the GetPay checkout page, browser initialization and remount, signed return routes, and server-side payment verification. Your app supplies the order, price, and result handler.

## Install and configure

Requires PHP 8.3 or newer and Laravel 12 or 13.

```bash
composer require sanzgrapher/getpay-sdk
```

Publish the configuration, because you set your integration class there:

```bash
php artisan vendor:publish --tag=getpay-config
```

| Environment variable | Purpose |
| --- | --- |
| `GETPAY_OPR_KEY`, `GETPAY_PAP_INFO`, `GETPAY_INS_KEY` | Merchant credentials supplied by GetPay |
| `GETPAY_BASE_URL`, `GETPAY_BUNDLE_URL`, `GETPAY_MERCHANT_STATUS_API_URL` | API base, browser SDK, and merchant-status URLs for the chosen environment |
| `GETPAY_WEBSITE_DOMAIN` | Registered checkout website domain, defaults to `APP_URL` |
| `GETPAY_CURRENCY`, `GETPAY_BUSINESS_NAME`, `GETPAY_THEME_COLOR`, `GETPAY_IMAGE_URL` | Default currency and branding |

Set `integration` in `config/getpay.php` to your implementation of `Sanzgrapher\GetPay\CheckoutIntegration`. This enables the package routes. Paths and route names are configurable. Checkout defaults to the `web` and `auth` middleware. Set `checkout_middleware` to add your own requirements.

## Connect your order

1. In your existing order or deposit action, persist a unique merchant client reference, an opaque checkout identifier, and the expected amount and currency. Calculate the payable amount from your own records.
2. Use the SDK to build options from that record. You can set buyer details, prefilled or disabled fields, and order summary HTML on the builder.
3. The adapter's `checkout(Request $request, string $checkout)` looks up the pending order by its opaque identifier, checks ownership or other checkout eligibility, and returns `['checkoutOptions' => $options]` plus any data needed by your view. Build the options from the same saved price and currency used for verification.
4. The adapter's `payment(string $clientReference)` returns the expected integer amount in minor units, currency, and a completion closure. The package calls the closure with the transaction ID, current merchant response, and the outcome (`true` for paid, `false` for failed, or `null` for processing). Persist the result idempotently, fulfill the order as appropriate, and return your result page or redirect.

The adapter looks like this. `Order` and the routes are yours:

```php
namespace App\Payments;

use App\Models\Order;
use Illuminate\Http\Request;
use Sanzgrapher\GetPay\CheckoutIntegration;
use Sanzgrapher\GetPay\GetPay;
use Sanzgrapher\GetPay\MinorUnits;

class OrderCheckout implements CheckoutIntegration
{
    public function checkout(Request $request, string $checkout): array
    {
        $order = Order::where('checkout_token', $checkout)
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->firstOrFail();

        return [
            'checkoutOptions' => app(GetPay::class)->checkoutOptions(
                $order->payment_reference,
                MinorUnits::toMajor($order->amount, $order->currency),
                $order->currency,
            )->toArray(),
        ];
    }

    public function payment(string $clientReference): array
    {
        $order = Order::where('payment_reference', $clientReference)->firstOrFail();

        return [
            'amount' => $order->amount, // integer, minor units
            'currency' => $order->currency,
            'complete' => function (string $transactionId, array $transaction, ?bool $paid) use ($order) {
                // The buyer can reload the return page, so only move a pending order.
                if ($paid !== null) {
                    Order::whereKey($order->id)->where('status', 'pending')->update([
                        'status' => $paid ? 'paid' : 'failed',
                        'transaction_id' => $transactionId,
                    ]);
                }

                return redirect()->route('orders.show', $order);
            },
        ];
    }
}
```

Start a checkout from your order action:

```php
use Sanzgrapher\GetPay\GetPay;
use Sanzgrapher\GetPay\MinorUnits;

$getPay = app(GetPay::class);
$options = $getPay->checkoutOptions(
    $order->payment_reference,
    MinorUnits::toMajor($order->amount, $order->currency),
    $order->currency,
)->userInfo(['name' => $order->name, 'email' => $order->email])
  ->toArray();

return response()->json($getPay->checkoutPayload($order->checkout_token, $options));
```

Include `@include('getpay::start')` on the page initiating checkout and call `await window.GetPayCheckout.start(payload, onError)` with the JSON returned by your order action. The SDK initializes GetPay and navigates to its checkout page. The SDK verifies a successful payment only when the signed success return resolves to a current merchant response with `SUCCESS` and the expected amount and currency. It calls the handler for a terminal `FAILED` response. A recognized payment with a nonterminal status stays processing. A success payload missing verification fields is rejected and can be retried. The merchant-status client uses bounded connection and response timeouts.

## Customize the UI

- Set `checkout_view` to a Blade view in your application and include `@include('getpay::mount')` within it. The partial accepts `loadingText`, `errorText`, `statusClass`, and `checkoutClass`. It gets the options and bundle URL from the package controller.
- Set the merchant theme and logo through environment configuration or the options builder. Pass project-specific receipt or order summary HTML via `orderInformationUi()`.
- Return your own confirmation or failure view from the completion handler. The app owns order status, fulfillment, and result-page access.

## Tests and provider documentation

Run `composer install` and `vendor/bin/phpunit` to execute the SDK tests with Laravel Testbench.

- [GetPay Web Checkout Integration](https://getpay.global/web-integration/)
- [GetPay Integration & Docs](https://getpay.global/integration-docs/)

## License

[MIT](LICENSE)
