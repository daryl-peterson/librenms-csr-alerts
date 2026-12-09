<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\Facades\Gate;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;

final class PluginSettings implements SettingsHook
{
    public function authorize(): bool
    {
        return Gate::allows('plugin.admin');
    }

    public function handle(): array
    {
        return [
            'title' => __('CSR Alerts'),
            'content_view' => 'csr-alerts::settings',
        ];
    }
}
