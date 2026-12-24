<div style="padding:10px 14px;text-align:left;">
    @forelse ($items as $item)
        @include('csr-alerts::bulletin', ['manage' => false])
    @empty
        <p class="text-muted">{{ __('No active outage bulletins.') }}</p>
    @endforelse
    @can('plugin.admin')
        <a href="{{ route('csr.outages.index') }}">{{ __('Manage outages') }}</a>
    @endcan
</div>
