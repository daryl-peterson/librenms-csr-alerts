<div class="table-responsive" style="padding: 0.75rem 1rem; font-size: 1.8rem;">
    <p role="status" class="text-center">
        <strong style="font-size: 3rem;">{{ number_format($total) }}</strong>
        {{ __('Open alerts') }}
    </p>

    @if ($locations->isNotEmpty())
        <table class="table table-striped" style="margin-bottom: 0;">
            <thead>
                <tr>
                    <th scope="col">{{ __('Location') }}</th>
                    <th scope="col" class="text-right whitespace-nowrap">{{ __('Open alerts') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($locations as $location)
                    <tr>
                        <th scope="row">{{ $location->name ?? __('Unassigned') }}</th>
                        <td class="text-right">{{ number_format($location->total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
