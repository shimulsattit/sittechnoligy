<?php

use App\Http\Controllers\SpaController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
|--------------------------------------------------------------------------
| Vue SPA entry point
|--------------------------------------------------------------------------
| Every non-API URL serves the same Blade shell; Vue Router handles
| the page routing in the browser.
|
| The shell needs no session/cookies/CSRF (admin auth is a Sanctum
| bearer token), so those middleware are skipped: no Set-Cookie, no
| session DB write per visit, and the HTML stays cacheable.
*/
Route::get('/{any?}', SpaController::class)
    ->where('any', '^(?!api/).*')
    ->withoutMiddleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
        PreventRequestForgery::class,
    ]);
