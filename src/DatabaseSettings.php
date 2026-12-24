<?php

namespace DRP\CsrAlerts;

use App\Models\Plugin;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

final class DatabaseSettings
{
    public static function configure(array $settings): void
    {
        $config = config('csr-alerts.connection');
        if (isset($settings['database_auth'])) {
            try {
                $saved = json_decode(Crypt::decryptString($settings['database_auth']), true, flags: JSON_THROW_ON_ERROR);
                $config = array_replace($config, Arr::only($saved, ['host', 'port', 'database', 'username', 'password']));
            } catch (\Throwable) {
                // Do not silently switch databases if the application key changed.
                $config['username'] = null;
                $config['password'] = null;
            }
        }
        config(['database.connections.csr_alerts' => $config]);
    }

    public static function display(): array
    {
        return Arr::only(config('database.connections.csr_alerts'), ['host', 'port', 'database', 'username']);
    }

    public static function save(array $changes): void
    {
        DB::transaction(function () use ($changes) {
            $plugin = Plugin::versionTwo()->where('plugin_name', PluginProvider::NAME)->lockForUpdate()->firstOrFail();
            $plugin->settings = array_replace((array) $plugin->settings, $changes);
            $plugin->saveOrFail();
        });
    }
}
