<nav class="tw:flex tw:justify-between" aria-label="{{ __('CSR Alerts') }}">
    <div class="tw:min-h-8 tw:p-2">
        <strong style="font-size:1.1em">CSR Alerts</strong> »
        @foreach (['plugin.page' => 'Plugin', 'csr.outages.index' => 'Active Outages', 'csr.outages.create' => 'Create Outage', 'csr.outages.history' => 'History', 'plugin.settings' => 'Settings'] as $name => $label)
            @if (!$loop->first)
                <span aria-hidden="true"> | </span>
            @endif
            @php($selected = request()->routeIs($name) || ($name === 'csr.outages.index' && request()->routeIs('csr.outages.edit')))
            <span @class(['pagemenu-selected' => $selected])>
                <a href="{{ route($name, str_starts_with($name, 'plugin.') ? ['plugin' => 'csr-alerts'] : []) }}"
                    @if ($selected) aria-current="page" @endif>{{ __($label) }}</a>
            </span>
        @endforeach
    </div>
</nav>
