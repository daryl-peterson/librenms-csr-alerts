<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\ServiceProvider;

final class PluginProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'csr-alerts');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
