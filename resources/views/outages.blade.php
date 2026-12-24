@extends('csr-alerts::management')
@section('outage_body')
<h1 class="h4" style="margin-top:0">{{ $history ? __('Resolved outages') : __('Active outages') }} ({{ $items->total() }})</h1>
@forelse ($items as $item)
    @include('csr-alerts::bulletin', ['manage' => true])
@empty
    <p>{{ $history ? __('No resolved bulletins yet.') : __('No active bulletins.') }}</p>
@endforelse
{{ $items->links() }}
@endsection
