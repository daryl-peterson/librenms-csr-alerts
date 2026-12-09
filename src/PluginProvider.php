<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\ServiceProvider;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;

final class PluginProvider extends ServiceProvider
{
    public const NAME = 'librenms-csr-alerts';

    public function boot(PluginManagerInterface $plugins): void
    {
        $plugins->publishHook(self::NAME, SettingsHook::class, PluginSettings::class);

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'csr-alerts');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
