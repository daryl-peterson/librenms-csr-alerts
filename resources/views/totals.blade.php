<div style="padding: 0.75rem 1rem;">
    <p role="status" class="text-center" style="font-size: 1.8rem;">
        <strong style="font-size: 3rem;">{{ number_format($total) }}</strong>
        {{ __('Open alerts') }}
    </p>

    @if ($locations->isEmpty())
        <p class="text-center">{{ __('No locations available.') }}</p>
    @else
        <ul class="list-unstyled" style="display: flex; flex-wrap: wrap; gap: 8px; margin: 0;">
            @foreach ($locations as $location)
                <li style="max-width: 100%;">
                    <a @class(['btn btn-lg', 'btn-danger' => $location['total'] > 0, 'btn-success' => $location['total'] === 0])
                        href="{{ route('faults', ['filter' => ['device.location_id' => $location['filter']]]) }}"
                        style="max-width: 100%; white-space: normal; overflow-wrap: anywhere;">
                        {{ $location['name'] }}
                        @if ($location['total'] > 0)
                            <span class="badge" style="margin-left: 4px;">{{ number_format($location['total']) }}</span>
                            <span class="sr-only">{{ __('open alerts') }}</span>
                        @else
                            <span class="sr-only">{{ __('No open alerts') }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
