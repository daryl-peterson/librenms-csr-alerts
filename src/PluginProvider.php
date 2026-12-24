<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\ServiceProvider;
use LibreNMS\Interfaces\Plugins\Hooks\MenuEntryHook;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;
use LibreNMS\Interfaces\Plugins\Hooks\SinglePageHook;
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
    public const VERSION = '0.3.4';

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/csr-alerts.php', 'csr-alerts');
        config([
            'csr-alerts.source' => config('database.default'),
        ]);
    }

    /**
     * Boot the plugin.
     *
     * @param PluginManagerInterface $plugins
     * @return void
     */
    public function boot(PluginManagerInterface $plugins): void {
        $plugins->publishHook(self::NAME, MenuEntryHook::class, PluginMenu::class);
        $plugins->publishHook(self::NAME, SettingsHook::class, PluginSettings::class);
        $plugins->publishHook(self::NAME, SinglePageHook::class, PluginPage::class);

        DatabaseSettings::configure($plugins->getSettings(self::NAME));
        // Adding lines marks the entire group as loaded. Preserve LibreNMS's built-in titles first.
        $this->app['translator']->load('*', 'widgets', $this->app->getLocale());
        $this->app['translator']->addLines([
            'widgets.csr-outage-bulletins.title' => __('Active Outage Bulletins'),
            'widgets.csr-alert-totals.title' => __('Alert Totals by Location'),
        ], $this->app->getLocale());
        if ($this->app->runningInConsole()) {
            $this->commands([UpgradeCommand::class, DatabaseCommand::class]);
            $this->app['events']->listen(\Illuminate\Console\Events\CommandFinished::class, AfterCoreMigration::class);
        }
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'csr-alerts');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
