<?php

namespace DRP\CsrAlerts;

use App\Http\Controllers\Widgets\WidgetController;
use App\Models\Alert;
use App\Models\AlertFault;
use Illuminate\Http\Request;
use Illuminate\View\View;
use LibreNMS\Enum\AlertState;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;

final class AlertTotalsController extends WidgetController
{
    protected string $name = 'csr-alert-totals';

    public function __construct(private readonly PluginManagerInterface $plugins)
    {
    }

    public function getTitle(): string
    {
        return __('Alert Totals by Location');
    }

    public function getView(Request $request): View|string
    {
        $this->authorize('viewAny', Alert::class);

        if (! $this->plugins->pluginEnabled(PluginProvider::NAME)) {
            return e(__('CSR Alerts is disabled in Plugin Admin.'));
        }

        $locations = AlertFault::query()
            ->open()
            ->onEnabledDevicesAndRules()
            ->hasAccess($request->user())
            ->where('alert_faults.state', '<>', AlertState::RECOVERED)
            ->join('devices', 'alert_faults.device_id', '=', 'devices.device_id')
            ->leftJoin('locations', 'devices.location_id', '=', 'locations.id')
            ->select('locations.location as name')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('locations.id', 'locations.location')
            ->orderByDesc('total')
            ->orderBy('locations.location')
            ->toBase()
            ->get();

        return view('csr-alerts::totals', [
            'locations' => $locations,
            'total' => $locations->sum('total'),
        ]);
    }
}
