<?php

return [
    'integration' => null,
    'checkout_view' => 'getpay::checkout',
    'checkout_path' => '/getpay/checkout/{checkout}',
    'checkout_route' => 'getpay.checkout',
    'checkout_middleware' => ['auth'],
    'success_path' => '/getpay/success',
    'success_route' => 'getpay.success',
    'failure_path' => '/getpay/failure',
    'failure_route' => 'getpay.failure',


    'opr_key' => env('GETPAY_OPR_KEY'),

    'pap_info' => env('GETPAY_PAP_INFO'),

    'ins_key' => env('GETPAY_INS_KEY', ''),

    'merchant_status_api_url' => env('GETPAY_MERCHANT_STATUS_API_URL'),

    'checkout_library_url' => env('GETPAY_BUNDLE_URL'),

    'base_url' => env('GETPAY_BASE_URL'),

    'business_name' => env('GETPAY_BUSINESS_NAME', env('APP_NAME')),

    'currency' => env('GETPAY_CURRENCY', 'USD'),

    'theme_color' => env('GETPAY_THEME_COLOR') ?: '#5662FF',

    'image_url' => env('GETPAY_IMAGE_URL', ''),

    // Domain registered with GetPay/NCHL for checkout (may differ from APP_URL in local UAT).
    'website_domain' => env('GETPAY_WEBSITE_DOMAIN', env('APP_URL', 'http://localhost')),

];
