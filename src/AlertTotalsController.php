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
        $dependencies = PluginSettings::dependencies($this->plugins->getSettings(PluginProvider::NAME));
        $alertCounts = AlertFault::query()
            ->open()
            ->when($dependencies['respect_dependencies'], fn(Builder $query) => $query->unreachable(false))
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
            ->toBase()
            ->groupBy(fn(Location $location) => CityState::label($location->location))
            ->map(function ($sites, $name) use ($alertCounts) {
                $ids = $sites->pluck('id');

                return [
                    'name' => $name,
                    'total' => $ids->sum(fn($id) => (int) $alertCounts->get($id, 0)),
                    'filter' => $ids->count() === 1 ? ['eq' => $ids->first()] : ['in' => $ids->implode(',')],
                ];
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE);

        /** Render the totals view with locations and fault filters */
        return view('csr-alerts::totals', [
            'locations' => $locations,
            'faultFilters' => $dependencies['hide_unreachable'] ? ['unreachable' => ['eq' => 0]] : [],
        ]);
    }
}
