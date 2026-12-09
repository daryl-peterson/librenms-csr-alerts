<?php

namespace DRP\CsrAlerts;

use App\Http\Controllers\Widgets\WidgetController;
use App\Models\Alert;
use App\Models\AlertFault;
use App\Models\Device;
use App\Models\Location;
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

        $user = $request->user();
        $alertCounts = AlertFault::query()
            ->open()
            ->onEnabledDevicesAndRules()
            ->hasAccess($user)
            ->where('alert_faults.state', '<>', AlertState::RECOVERED)
            ->join('devices', 'alert_faults.device_id', '=', 'devices.device_id')
            ->leftJoin('locations', 'devices.location_id', '=', 'locations.id')
            ->select('locations.id as location_id')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('locations.id')
            ->toBase()
            ->get()
            ->pluck('total', fn (object $row) => $row->location_id ?? '');

        $locations = Location::hasAccess($user)
            ->orderBy('location')
            ->orderBy('id')
            ->get(['id', 'location'])
            ->map(fn (Location $location) => [
                'name' => $location->location,
                'total' => (int) $alertCounts->get($location->id, 0),
                'filter' => ['eq' => $location->id],
            ]);

        $unassignedCount = (int) $alertCounts->get('', 0);
        if ($unassignedCount > 0 || Device::hasAccess($user)->whereNull('location_id')->exists()) {
            $locations->push([
                'name' => __('Unassigned'),
                'total' => $unassignedCount,
                'filter' => ['is_empty' => 1],
            ]);
        }

        return view('csr-alerts::totals', [
            'locations' => $locations,
            'total' => $locations->sum('total'),
        ]);
    }
}
