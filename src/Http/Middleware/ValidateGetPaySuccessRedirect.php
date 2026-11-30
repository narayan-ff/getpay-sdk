<?php

namespace Sanzgrapher\GetPay\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Sanzgrapher\GetPay\SuccessRedirectParser;

class ValidateGetPaySuccessRedirect
{
    public function __construct(private SuccessRedirectParser $parser) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $signaturePayload = urldecode((string) $request->query('signature', ''));
        $parsed = $this->parser->parse($signaturePayload);
        $siblingToken = (string) $request->query('token', '');

        // Nested full signed URL in signature param (feature tests / intentional nest).
        if ($parsed !== null && $this->isAbsoluteUrl($parsed['signature'])) {
            if (! Request::create($parsed['signature'])->hasValidSignature()) {
                abort(403);
            }

            $request->merge(['token' => $parsed['token']]);

            return $next($request);
        }

        // Real GetPay: appends ?token= onto signed URL → ?signature=HASH?token=TOKEN
        if ($parsed !== null) {
            if (! $this->signedPathIsValid($request, $parsed['signature'])) {
                abort(403);
            }

            $request->merge(['token' => $parsed['token']]);

            return $next($request);
        }

        // GetPay used &token= when URL already had query params.
        if ($siblingToken !== '' && $signaturePayload !== '') {
            if (! $request->hasValidSignature(absolute: true, ignoreQuery: ['token'])) {
                abort(403);
            }

            $request->merge(['token' => $siblingToken]);

            return $next($request);
        }

        abort(403);
    }

    private function isAbsoluteUrl(string $value): bool
    {
        return str_starts_with($value, 'http://') || str_starts_with($value, 'https://');
    }

    /**
     * Validate Laravel signature for current path using a clean hash (no nested token).
     */
    private function signedPathIsValid(Request $request, string $signatureHash): bool
    {
        $query = array_filter([
            'expires' => $request->query('expires'),
            'signature' => $signatureHash,
        ], static fn ($value) => $value !== null && $value !== '');

        return Request::create($request->url().'?'.http_build_query($query))->hasValidSignature();
    }
}
