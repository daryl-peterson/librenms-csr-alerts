<?php

namespace DRP\CsrAlerts;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;

final class OutageController
{
    public function __construct(PluginManagerInterface $plugins)
    {
        abort_unless($plugins->pluginEnabled(PluginProvider::NAME), 404);
    }

    public function index()
    {
        return view('csr-alerts::outages', ['items' => Outage::active()->paginate(20), 'history' => false]);
    }

    public function history()
    {
        return view('csr-alerts::outages', [
            'items' => Outage::whereNotNull('resolved_at')->latest('resolved_at')->paginate(20),
            'history' => true,
        ]);
    }

    public function form(?int $id = null)
    {
        return view('csr-alerts::form', [
            'item' => $id ? Outage::active()->findOrFail($id) : new Outage(['starts_at' => now()]),
        ]);
    }

    public function save(Request $request, ?int $id = null)
    {
        $data = $request->validate([
            'area' => 'required|string|max:255',
            'severity' => ['required', Rule::in(array_keys(Outage::TYPES))],
            'message' => 'required|string|max:2000',
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i', $request->input('severity') === 'maintenance' ? 'date' : 'before_or_equal:now'],
            'estimated_end' => 'nullable|date_format:Y-m-d\TH:i|after:starts_at',
        ]);

        // Normalize browser-local date strings for both inserts and bulk updates.
        return $this->publish($request, $id, (new Outage($data))->getAttributes());
    }

    public function resolve(Request $request, int $id)
    {
        return $this->publish($request, $id, ['resolved_at' => now()]);
    }

    private function publish(Request $request, ?int $id, array $data)
    {
        $data['updated_by'] = $request->user()->username;
        if ($id === null) {
            (new Outage())->forceFill($data)->save();
        } else {
            $request->validate(['revision' => 'required|integer|min:1']);
            $data['revision'] = DB::raw('revision + 1');
            $changed = Outage::whereNull('resolved_at')->whereKey($id)
                ->where('revision', $request->integer('revision'))->update($data);
            if (! $changed) {
                return redirect()->route('csr.outages.index')->withErrors(__('This bulletin changed. Review the latest version before trying again.'));
            }
        }

        return redirect()->route('csr.outages.index')->with('csr_notice',
            isset($data['resolved_at']) ? __('Bulletin moved to history.') : __('Bulletin published.'));
    }
}
