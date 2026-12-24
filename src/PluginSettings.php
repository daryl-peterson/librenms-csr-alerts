<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\Facades\Gate;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;

/**
 * CSR Alerts Plugin Settings
 *
 * @package     librenms-csr-alerts
 * @author      Daryl Peterson <daryl.peterson@gmail.com>
 * @copyright   Copyright (c) 2026, Daryl Peterson
 * @license     https://opensource.org MIT License
 * @link        https://github.com/daryl-peterson/
 * @since       0.0.1
 */
final class PluginSettings implements SettingsHook {

    /**
     * Authorize the plugin settings.
     *
     * @return bool
     */
    public function authorize(): bool {
        return Gate::allows('plugin.admin');
    }

    /**
     * Get the plugin dependencies.
     *
     * @param array $settings
     * @return array
     */
    public static function dependencies(array $settings): array {
        return [
            'respect_dependencies' => (bool) ($settings['respect_dependencies'] ?? true),
            'hide_unreachable' => (bool) ($settings['hide_unreachable'] ?? true),
        ];
    }

    public static function projectInfo(): array
    {
        $package = json_decode(file_get_contents(__DIR__ . '/../composer.json'), true, flags: JSON_THROW_ON_ERROR);
        $funding = array_column($package['funding'], 'url', 'type');

        return [
            'author' => $package['authors'][0],
            'sourceUrl' => $package['homepage'],
            'version' => PluginProvider::VERSION,
            'sponsorUrl' => $funding['github'],
            'coffeeUrl' => $funding['other'],
        ];
    }

    /**
     * Handle the plugin settings.
     *
     * @param array $settings
     * @return array
     */
    public function handle(array $settings = []): array {
        return [
            'title' => __('CSR Alerts'),
            'content_view' => 'csr-alerts::settings',
            'settings' => [
                'databaseFields' => DatabaseSettings::display(),
                'hasDatabaseAuth' => isset($settings['database_auth']),
                'databaseStatus' => OutageDatabase::status(),
                'dependencies' => self::dependencies($settings),
                ...self::projectInfo(),
            ],
        ];
    }
}
