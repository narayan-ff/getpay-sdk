# GetPay SDK for Laravel

Plug-and-play [GetPay](https://getpay.global/web-integration/) web checkout helpers for Laravel. Protocol concerns (token HMAC, merchant-status, checkout options, success redirect parse) live here so apps stay thin.

## Install (path package)

Already wired in the example application via Composer path repo:

```json
"repositories": [{ "type": "path", "url": "packages/getpay-sdk" }],
"require": { "sanzgrapher/getpay-sdk": "*" }
```

Publish config (optional):

```bash
php artisan vendor:publish --tag=getpay-config
```

## Environment


| Variable                         | Purpose                                                     |
| -------------------------------- | ----------------------------------------------------------- |
| `GETPAY_OPR_KEY`                 | Operator hash key (token HMAC + JS options)                 |
| `GETPAY_PAP_INFO`                | Institution/MID/TID blob                                    |
| `GETPAY_INS_KEY`                 | Institution key (empty string if operator-hosted)           |
| `GETPAY_MERCHANT_STATUS_API_URL` | `{baseURL}/v1/secure-merchant/transactions/merchant-status` |
| `GETPAY_BUNDLE_URL`              | Checkout JS bundle URL                                      |
| `GETPAY_BASE_URL`                | UAT or production API base                                  |
| `GETPAY_BUSINESS_NAME`           | Shown on hosted checkout                                    |
| `GETPAY_CURRENCY`                | Default currency (e.g. `USD`)                               |
| `GETPAY_THEME_COLOR`             | Hex theme                                                   |
| `GETPAY_IMAGE_URL`               | Logo URL for checkout                                       |


## Usage

### Share public config to the browser

```php
use Sanzgrapher\GetPay\Facades\GetPay;

// Inertia share / API:
return GetPay::frontendConfig();
// papInfo, oprKey, insKey, checkoutLibraryUrl, baseUrl, businessName, imageUrl, currency, themeColor
```

Do **not** send `merchant_status_api_url` to the client.

### Build checkout options (server)

```php
use Sanzgrapher\GetPay\CheckoutOptionsBuilder;
use Sanzgrapher\GetPay\GetPayConfig;

$options = CheckoutOptionsBuilder::make(app(GetPayConfig::class))
    ->clientRequestId($clientReference) // omit or set — never empty string
    ->price(1000.00)
    ->currency('USD')
    ->websiteDomain(config('app.url'))
    ->callbackUrls($successUrl, $failUrl)
    ->orderInformationUi($html)
    ->userInfo(['name' => $user->name, 'email' => $user->email])
    ->toArray();
```

### App integration pattern (example application)

GetPay’s four pages map like this — **init the SDK on the payment page**, not on the product page:

1. **Product / cart** — create pending order server-side, redirect browser to `/payment?booking=…` (or pass order query params).
2. **Payment page** — branded shell + `<div id="checkout"></div>`; server builds options (`CheckoutOptionsBuilder`); JS loads bundle + `initialize()`. Callbacks point at success/fail URLs.
3. **Fail URL** — iframe breakout + mark payment failed + merchant-status.
4. **Success URL** — iframe breakout + token HMAC + merchant-status + confirm.

Do **not** call `initialize()` on the product page and hop to a bare `/payment` via `onSuccess` — that leaves an empty shell and fights caching. Prefer Example Store’s auto-checkout on the payment page.

```js
const checkout = new window.GetPay({
  ...options,
  onSuccess: () => {}, // already on payment page
  onError,
});
checkout.initialize();
```

GetPay still requires a dedicated `#checkout` mount and iframe breakout on success/fail ([docs](https://getpay.global/web-integration/)).

### Verify return

```php
use Sanzgrapher\GetPay\MerchantStatusClient;
use Sanzgrapher\GetPay\TokenValidator;

$transactionId = app(TokenValidator::class)->transactionId($token);
$clientReference = app(MerchantStatusClient::class)->clientReference($transactionId);
// Look up your Payment/Booking by client_reference, then confirm.
```

### Success redirect middleware

GetPay nests the Laravel signed query inside `?signature=...`. Alias registered as `getpay.redirect`:

```php
Route::get('/payments/getpay/success', [PaymentController::class, 'success'])
    ->middleware('getpay.redirect')
    ->name('payments.getpay.success');
```

Prefer Laravel signed URLs for `successUrl`.

## App vs package


| In this package          | Keep in the app                   |
| ------------------------ | --------------------------------- |
| Token HMAC               | Booking / payment models          |
| Merchant-status HTTP     | Amounts, deposits, business rules |
| Checkout options builder | Order summary HTML branding       |
| Frontend config helper   | Routes, controllers, React pages  |
| Success redirect parse   | Auth / login-after-pay            |


## Tests

From the package directory (installs Testbench locally):

```bash
cd packages/getpay-sdk
composer install
./vendor/bin/phpunit
```

## Docs

- [Web Checkout Integration](https://getpay.global/web-integration/)
- [Integration & Docs](https://getpay.global/integration-docs/)

## Author

**Narayan Dhakal** - [101717917+sanzgrapher@users.noreply.github.com](mailto:101717917+sanzgrapher@users.noreply.github.com)