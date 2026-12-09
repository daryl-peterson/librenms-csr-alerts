<?php

namespace DRP\CsrAlerts;

use App\Http\Controllers\Widgets\WidgetController;
use App\Models\Alert;
use App\Models\AlertFault;
use App\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use LibreNMS\Enum\AlertState;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;

/**
 * Alert Totals Controller
 *
 * @package     librenms-csr-alerts
 * @author      Daryl Peterson <daryl.peterson@gmail.com>
 * @copyright   Copyright (c) 2026, Daryl Peterson
 * @license     https://opensource.org MIT License
 * @link        https://github.com/daryl-peterson/
 * @since       0.0.1
 */
final class AlertTotalsController extends WidgetController {
    protected string $name = 'csr-alert-totals';

    public function __construct(private readonly PluginManagerInterface $plugins) {
    }

    /**
     * Get the title of the widget.
     *
     * @return string
     */
    public function getTitle(): string {
        return __('Alert Totals by Location');
    }

    /**
     * Get the view for the widget.
     *
     * @param Request $request
     * @return View|string
     */
    public function getView(Request $request): View|string {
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
            ->whereNotNull('devices.location_id')
            ->select('devices.location_id')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('devices.location_id')
            ->toBase()
            ->pluck('total', 'location_id');

        $locations = Location::query()
            ->whereHas('devices', fn(Builder $devices) => $devices->hasAccess($user))
            ->orderBy('location')
            ->orderBy('id')
            ->get(['id', 'location'])
            ->map(fn(Location $location) => [
                'id' => $location->id,
                'name' => $location->location,
                'total' => (int) $alertCounts->get($location->id, 0),
            ]);

        return view('csr-alerts::totals', [
            'locations' => $locations,
        ]);
    }
}
