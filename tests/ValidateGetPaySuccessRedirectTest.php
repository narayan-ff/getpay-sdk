<?php

namespace Sanzgrapher\GetPay\Tests;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\Test;
use Sanzgrapher\GetPay\Http\Middleware\ValidateGetPaySuccessRedirect;

class ValidateGetPaySuccessRedirectTest extends TestCase
{
    protected function defineRoutes($router): void
    {
        Route::get('/test-success', fn (Request $request) => response($request->input('token')))
            ->middleware(ValidateGetPaySuccessRedirect::class)
            ->name('test.success');
    }

    #[Test]
    public function it_accepts_a_token_appended_with_an_ampersand(): void
    {
        $signed = URL::signedRoute('test.success');

        $this->get($signed.'&token=abc123')
            ->assertOk()
            ->assertSee('abc123');
    }

    #[Test]
    public function it_accepts_a_token_appended_with_a_question_mark(): void
    {
        $signed = URL::signedRoute('test.success');

        $this->get($signed.'?token=abc123')
            ->assertOk()
            ->assertSee('abc123');
    }

    #[Test]
    public function it_rejects_a_tampered_signature_with_an_ampersand_token(): void
    {
        $signed = URL::signedRoute('test.success');

        $this->get($signed.'0&token=abc123')->assertForbidden();
    }

    #[Test]
    public function it_rejects_a_request_without_a_signature(): void
    {
        $this->get('/test-success?token=abc123')->assertForbidden();
    }
}
