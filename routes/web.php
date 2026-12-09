<?php

use DRP\CsrAlerts\AlertTotalsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('ajax/dash')
    ->name('widget.')
    ->group(function (): void {
        Route::post('csr-alert-totals', AlertTotalsController::class)->name('csr-alert-totals');
    });
