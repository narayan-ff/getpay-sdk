<?php

namespace Sanzgrapher\GetPay;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Sanzgrapher\GetPay\Http\Middleware\ValidateGetPaySuccessRedirect;

class GetPayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/getpay.php', 'getpay');

        $this->app->singleton(GetPayConfig::class, function (): GetPayConfig {
            return GetPayConfig::fromArray(config('getpay', []));
        });

        $this->app->singleton(GetPay::class, function ($app): GetPay {
            return new GetPay($app->make(GetPayConfig::class));
        });

        $this->app->singleton(TokenValidator::class, function ($app): TokenValidator {
            return new TokenValidator($app->make(GetPayConfig::class));
        });

        $this->app->singleton(MerchantStatusClient::class, function ($app): MerchantStatusClient {
            return new MerchantStatusClient($app->make(GetPayConfig::class));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/getpay.php' => config_path('getpay.php'),
            ], 'getpay-config');
        }

        /** @var Router $router */
        $router = $this->app->make(Router::class);
        $router->aliasMiddleware('getpay.redirect', ValidateGetPaySuccessRedirect::class);
    }
}
