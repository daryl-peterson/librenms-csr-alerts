<nav aria-label="{{ __('CSR Alerts') }}" style="display:flex;align-items:center;flex-wrap:wrap;gap:6px 14px;">
    <strong>CSR Alerts »</strong>
    @foreach (['plugin.settings' => 'Plugin', 'csr.outages.index' => 'Active Outages', 'csr.outages.create' => 'Create Outage', 'csr.outages.history' => 'History'] as $name => $label)
        @if (request()->routeIs($name))
            <strong aria-current="page">{{ __($label) }}</strong>
        @else
            <a href="{{ route($name, $name === 'plugin.settings' ? ['plugin' => 'csr-alerts'] : []) }}">{{ __($label) }}</a>
        @endif
    @endforeach
</nav>
