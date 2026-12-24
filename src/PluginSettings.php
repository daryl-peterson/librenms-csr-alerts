<?php

namespace DRP\CsrAlerts;

use Composer\InstalledVersions;
use Illuminate\Support\Facades\Gate;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;

final class PluginSettings implements SettingsHook
{
    public function authorize(): bool
    {
        return Gate::allows('plugin.admin');
    }

    public static function dependencies(array $settings): array
    {
        return [
            'respect_dependencies' => (bool) ($settings['respect_dependencies'] ?? true),
            'hide_unreachable' => (bool) ($settings['hide_unreachable'] ?? true),
        ];
    }

    public function handle(array $settings = []): array
    {
        $package = json_decode(file_get_contents(__DIR__ . '/../composer.json'), true, flags: JSON_THROW_ON_ERROR);
        $funding = array_column($package['funding'], 'url', 'type');

        return [
            'title' => __('CSR Alerts'),
            'content_view' => 'csr-alerts::settings',
            'settings' => [
                'dependencies' => self::dependencies($settings),
                'author' => $package['authors'][0],
                'sourceUrl' => $package['homepage'],
                'version' => InstalledVersions::getPrettyVersion($package['name']) ?? __('Unknown'),
                'sponsorUrl' => $funding['github'],
                'coffeeUrl' => $funding['other'],
            ],
        ];
    }
}
