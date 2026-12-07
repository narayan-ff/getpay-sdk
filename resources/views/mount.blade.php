<p id="getpay-loading" role="status" class="{{ $statusClass ?? '' }}"
    data-error="{{ $errorText ?? __('Payment unavailable.') }}">
    {{ $loadingText ?? __('Opening payment…') }}
</p>
<div id="checkout" class="{{ $checkoutClass ?? '' }}"></div>
@include('getpay::browser')
<script>
    window.GetPayCheckout.mount(
        {{ Illuminate\Support\Js::from($checkoutLibraryUrl) }},
        {{ Illuminate\Support\Js::from($checkoutOptions) }}
    );
</script>
