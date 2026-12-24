<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\ServiceProvider;
use LibreNMS\Interfaces\Plugins\Hooks\MenuEntryHook;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;

/**
 * CSR Alerts Plugin Provider
 *
 * @package     librenms-csr-alerts
 * @author      Daryl Peterson <daryl.peterson@gmail.com>
 * @copyright   Copyright (c) 2026, Daryl Peterson
 * @license     https://opensource.org MIT License
 * @link        https://github.com/daryl-peterson/
 * @since       0.0.1
 */
final class PluginProvider extends ServiceProvider {
    public const NAME = 'csr-alerts';
    public const VERSION = '0.3.0';

    /**
     * Boot the plugin.
     *
     * @param PluginManagerInterface $plugins
     * @return void
     */
    public function boot(PluginManagerInterface $plugins): void {
        $plugins->publishHook(self::NAME, MenuEntryHook::class, PluginMenu::class);
        $plugins->publishHook(self::NAME, SettingsHook::class, PluginSettings::class);

        $this->loadMigrationsFrom(__DIR__ . "/../database/migrations");
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'csr-alerts');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
