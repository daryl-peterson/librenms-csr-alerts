<?php

use DRP\CsrAlerts\AlertTotalsController;
use DRP\CsrAlerts\BulletinWidget;
use DRP\CsrAlerts\OutageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('ajax/dash')
    ->name('widget.')
    ->group(function (): void {
        Route::post('csr-alert-totals', AlertTotalsController::class)->name('csr-alert-totals');
        Route::post("csr-outage-bulletins", BulletinWidget::class)->name("csr-outage-bulletins");
    });

Route::middleware(['web', 'auth', 'can:plugin.admin'])
    ->prefix('csr-alerts/outages')
    ->name('csr.outages.')
    ->controller(OutageController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('history', 'history')->name('history');
        Route::get('create', 'form')->name('create');
        Route::get('{id}/edit', 'form')->whereNumber('id')->name('edit');
        Route::post('/', 'save')->name('store');
        Route::put('{id}', 'save')->whereNumber('id')->name('update');
        Route::post('{id}/resolve', 'resolve')->whereNumber('id')->name('resolve');
    });
