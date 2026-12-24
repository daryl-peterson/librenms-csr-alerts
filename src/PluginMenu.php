<?php

namespace DRP\CsrAlerts;

use Illuminate\Support\Facades\Gate;
use LibreNMS\Interfaces\Plugins\Hooks\MenuEntryHook;

final class PluginMenu implements MenuEntryHook
{
    public function authorize(): bool
    {
        return Gate::allows('plugin.admin');
    }

    public function handle(string $pluginName): array
    {
        return ['csr-alerts::menu', ['pluginName' => $pluginName]];
    }
}
