@php
    $color = $item->resolved_at ? '#278345' : ['outage' => '#bc3636', 'degraded' => '#995700', 'maintenance' => '#2368a2'][$item->severity];
    $time = 'M j, g:i A T';
@endphp
<article style="border-left:4px solid {{ $color }};padding:8px 12px;margin-bottom:14px;overflow-wrap:anywhere;">
    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:6px 10px;">
        <span style="background:{{ $color }};color:white;padding:3px 7px;border-radius:4px;font-weight:600;font-size:12px;">
            {{ __(\DRP\CsrAlerts\Outage::TYPES[$item->severity]) }}
        </span>
        <strong>{{ $item->area }}</strong>
    </div>
    <p style="white-space:pre-wrap;margin:8px 0;">{{ $item->message }}</p>
    <small>
        {{ $item->starts_at->isFuture() ? __('Starts') : __('Started') }} {{ $item->starts_at->format($time) }}
        @if ($item->resolved_at)
            · {{ __('Resolved') }} {{ $item->resolved_at->format($time) }}
        @elseif ($item->estimated_end)
            · {{ __('Estimated restoration') }} {{ $item->estimated_end->format($time) }}
            @if ($item->estimated_end->isPast()) <strong>{{ __('Estimate passed') }}</strong> @endif
        @else
            · {{ __('Restoration time unknown') }}
        @endif
        <br>{{ __('Updated') }} {{ $item->updated_at->format($time) }}
        @if ($manage) · {{ $item->updated_by }} @endif
    </small>
    @if ($manage && ! $item->resolved_at)
        <div style="display:flex;gap:10px;margin-top:10px;align-items:baseline;">
            <a class="btn btn-default btn-sm" href="{{ route('csr.outages.edit', $item->id) }}">{{ __('Edit') }}</a>
            <details>
                <summary style="cursor:pointer;">{{ __('Resolve') }}</summary>
                <form method="post" action="{{ route('csr.outages.resolve', $item->id) }}">
                    @csrf
                    <input type="hidden" name="revision" value="{{ $item->revision }}">
                    <p>{{ __('Remove this bulletin from dashboards and move it to history?') }}</p>
                    <button class="btn btn-success btn-sm" type="submit">{{ __('Confirm resolution') }}</button>
                </form>
            </details>
        </div>
    @endif
</article>
