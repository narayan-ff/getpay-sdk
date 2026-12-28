<?php

namespace Sanzgrapher\GetPay\Tests;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\DataProvider;
use Sanzgrapher\GetPay\CheckoutIntegration;

class SettlementTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $defaults = require __DIR__.'/../config/getpay.php';
        $app['config']->set('getpay', array_merge($defaults, $app['config']->get('getpay'), [
            'integration' => FakeIntegration::class,
        ]));
        // Testbench sets config after providers register, so bind the integration here.
        $app->bind(CheckoutIntegration::class, FakeIntegration::class);
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
    }

    public static function returns(): array
    {
        return [
            'paid' => ['success', 'SUCCESS', 25.5, 'USD', 200, 'paid'],
            'wrong amount' => ['success', 'SUCCESS', 1.0, 'USD', 403, null],
            'wrong currency' => ['success', 'SUCCESS', 25.5, 'NPR', 403, null],
            'paid but on the failure route' => ['failure', 'SUCCESS', 25.5, 'USD', 403, null],
            'failed' => ['failure', 'FAILED', 25.5, 'USD', 200, 'failed'],
            'still processing' => ['success', 'PENDING', 25.5, 'USD', 200, 'processing'],
        ];
    }

    #[DataProvider('returns')]
    public function test_return_is_settled_from_the_merchant_status(
        string $route,
        string $status,
        float $amount,
        string $currency,
        int $expectedCode,
        ?string $expectedBody,
    ): void {
        Http::fake(['getpay.test/*' => Http::response(['data' => [
            'clientId' => 'order-1',
            'status' => $status,
            'amount' => $amount,
            'currency' => $currency,
        ]])]);

        $response = $this->get($this->returnUrl($route, 'test-opr-key'))->assertStatus($expectedCode);

        if ($expectedBody !== null) {
            $response->assertSee($expectedBody);
        }
    }

    public function test_forged_token_never_reaches_the_merchant_status_api(): void
    {
        Http::fake();

        $this->get($this->returnUrl('success', 'someone-elses-key'))->assertForbidden();

        Http::assertNothingSent();
    }

    public function test_unavailable_merchant_status_does_not_settle(): void
    {
        Http::fake(['getpay.test/*' => Http::response([], 500)]);

        $this->get($this->returnUrl('success', 'test-opr-key'))->assertStatus(503);
    }

    private function returnUrl(string $route, string $oprKey): string
    {
        $token = base64_encode(json_encode([
            'id' => 'txn-1',
            'oprSecret' => base64_encode(hash('sha256', $oprKey.'txn-1', true)),
        ]));

        return $route === 'success'
            ? URL::signedRoute('getpay.success').'?token='.urlencode($token)
            : route('getpay.failure', ['token' => $token]);
    }
}

class FakeIntegration implements CheckoutIntegration
{
    public function checkout(Request $request, string $checkout): array
    {
        return ['checkoutOptions' => []];
    }

    public function payment(string $clientReference): array
    {
        return [
            'amount' => 2550,
            'currency' => 'USD',
            'complete' => fn (string $transactionId, array $transaction, ?bool $paid) => match ($paid) {
                true => 'paid',
                false => 'failed',
                null => 'processing',
            },
        ];
    }
}
