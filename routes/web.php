<?php

use DRP\CsrAlerts\AlertTotalsController;
use DRP\CsrAlerts\BulletinWidget;
use DRP\CsrAlerts\DatabaseUpgradeController;
use DRP\CsrAlerts\OutageController;
use DRP\CsrAlerts\SettingsController;
use DRP\CsrAlerts\RequireOutageDatabase;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('ajax/dash')
    ->name('widget.')
    ->group(function (): void {
        Route::post('csr-alert-totals', AlertTotalsController::class)->name('csr-alert-totals');
        Route::post("csr-outage-bulletins", BulletinWidget::class)->name("csr-outage-bulletins");
    });

Route::middleware(['web', 'auth', 'can:plugin.admin'])
    ->prefix('csr-alerts/database')
    ->name('csr.database.')
    ->group(function (): void {
        Route::post('test', [DatabaseUpgradeController::class, 'check'])->name('test');
        Route::post('upgrade', [DatabaseUpgradeController::class, 'upgrade'])->name('upgrade');
        Route::post('credentials', [SettingsController::class, 'credentials'])->name('credentials');
        Route::post('dependencies', [SettingsController::class, 'dependencies'])->name('dependencies');
    });

Route::middleware(['web', 'auth', 'can:plugin.admin', RequireOutageDatabase::class])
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
