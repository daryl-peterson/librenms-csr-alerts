<?php

namespace DRP\CsrAlerts;

use App\Http\Controllers\Widgets\WidgetController;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\View\View;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;

final class BulletinWidget extends WidgetController
{
    protected string $name = 'csr-outage-bulletins';

    public function __construct(private readonly PluginManagerInterface $plugins)
    {
    }

    public function getTitle(): string
    {
        return __('Active Outage Bulletins');
    }

    public function getView(Request $request): View|string
    {
        $this->authorize('viewAny', Alert::class);
        if (! $this->plugins->pluginEnabled(PluginProvider::NAME)) {
            return e(__('CSR Alerts is disabled in Plugin Admin.'));
        }

        $status = OutageDatabase::status();
        if ($status !== OutageDatabase::Ready) {
            return e($status === OutageDatabase::Pending
                ? __('Outage bulletins need a database upgrade. Ask a plugin administrator to open Plugins → CSR Alerts.')
                : __('Outage bulletins are unavailable. Ask an administrator to check the CSR Alerts database.'));
        }

        return view('csr-alerts::bulletins', ['items' => Outage::active()->get()]);
    }
}
