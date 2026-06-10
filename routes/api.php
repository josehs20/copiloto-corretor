<?php

use App\Http\Controllers\WebhookPaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/payments', [WebhookPaymentController::class, 'handle'])
    ->name('webhooks.payments')
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);