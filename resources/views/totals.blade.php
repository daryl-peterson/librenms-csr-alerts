<div style="padding: 0.75rem 1rem;">
    @if ($locations->isEmpty())
        <p class="text-center">{{ __('No locations available.') }}</p>
    @else
        <ul class="list-unstyled" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 190px), 1fr)); grid-auto-rows: 1fr; gap: 8px; margin: 0;">
            @foreach ($locations as $location)
                <li style="min-width: 0;">
                    <a @class(['btn btn-lg', 'btn-danger' => $location['total'] > 0, 'btn-success' => $location['total'] === 0])
                        href="{{ route('faults', ['filter' => ['device.location_id' => ['eq' => $location['id']]]]) }}"
                        style="display: grid; place-items: center; width: 100%; height: 100%; min-height: 48px; white-space: normal; overflow-wrap: anywhere;">
                        <span>
                            <strong>{{ number_format($location['total']) }}</strong>
                            <span class="sr-only">{{ trans_choice('open alert|open alerts', $location['total']) }}</span>
                            - {{ $location['name'] }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
