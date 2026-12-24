<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\Facades\Gate;
use LibreNMS\Interfaces\Plugins\Hooks\SinglePageHook;

final class PluginPage implements SinglePageHook
{
    public function authorize(): bool
    {
        return Gate::allows('plugin.admin');
    }

    public function handle(): array
    {
        return [
            'title' => __('CSR Alerts'),
            'content_view' => 'csr-alerts::plugin',
            'settings' => PluginSettings::projectInfo(),
        ];
    }
}
