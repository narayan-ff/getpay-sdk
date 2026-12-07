<?php

namespace Sanzgrapher\GetPay;

use Illuminate\Support\Facades\URL;

class GetPay
{
    public function __construct(private GetPayConfig $config) {}

    public function config(): GetPayConfig
    {
        return $this->config;
    }

    public function checkoutOptions(string $reference, float $amount, string $currency): CheckoutOptionsBuilder
    {
        return CheckoutOptionsBuilder::make($this->config)
            ->clientRequestId($reference)
            ->price($amount)
            ->currency(strtoupper($currency))
            ->websiteDomain(rtrim($this->config->websiteDomain ?: config('app.url'), '/'))
            ->callbackUrls(
                URL::signedRoute(config('getpay.success_route')),
                route(config('getpay.failure_route')),
            );
    }

    /** @return array{payment_url: string, checkout_options: array, checkout_library_url: ?string} */
    public function checkoutPayload(string $checkout, array $options): array
    {
        return [
            'payment_url' => route(config('getpay.checkout_route'), ['checkout' => $checkout]),
            'checkout_options' => $options,
            'checkout_library_url' => $this->config->checkoutLibraryUrl,
        ];
    }

    /** Verify and apply a transaction from a validated return or an operator reconciliation. */
    public function settle(string $transactionId, bool $allowSuccess = true): mixed
    {
        $transaction = app(MerchantStatusClient::class)->transaction($transactionId);
        abort_if($transaction === null, 503, 'GetPay status is currently unavailable.');

        $status = strtoupper($transaction['status'] ?? '');
        abort_if($status === '', 403);

        $payment = app(CheckoutIntegration::class)->payment($transaction['clientId']);

        if ($status === 'SUCCESS') {
            $amount = $transaction['amount'];
            $currency = $transaction['currency'];
            abort_unless(
                $allowSuccess
                    && is_numeric($amount) && is_finite((float) $amount) && is_string($currency)
                    && strtoupper($currency) === strtoupper($payment['currency'])
                    && MinorUnits::fromMajor((float) $amount, $currency) === $payment['amount'],
                403,
            );
        }

        return $payment['complete']($transactionId, $transaction, match ($status) {
            'SUCCESS' => true,
            'FAILED' => false,
            default => null,
        });
    }

    /**
     * Public keys/URLs safe to share with the browser for `new GetPay(options)`.
     * Does not include merchant-status API URL (server-only).
     *
     * @return array{
     *     papInfo: string,
     *     oprKey: string,
     *     insKey: string,
     *     checkoutLibraryUrl: string,
     *     baseUrl: string,
     *     businessName: string,
     *     imageUrl: string,
     *     currency: string,
     *     themeColor: string,
     *     websiteDomain: string
     * }
     */
    public function frontendConfig(): array
    {
        return [
            'papInfo' => $this->config->papInfo ?? '',
            'oprKey' => $this->config->oprKey ?? '',
            'insKey' => $this->config->insKey,
            'checkoutLibraryUrl' => $this->config->checkoutLibraryUrl ?? '',
            'baseUrl' => $this->config->baseUrl ?? '',
            'businessName' => $this->config->businessName ?? '',
            'imageUrl' => $this->config->imageUrl,
            'currency' => $this->config->currency,
            'themeColor' => $this->config->themeColor,
            'websiteDomain' => rtrim($this->config->websiteDomain ?? '', '/'),
        ];
    }
}
