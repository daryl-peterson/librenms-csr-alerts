@extends('csr-alerts::management')
@section('outage_body')
<h1 class="h4" style="margin-top:0">{{ $item->exists ? __('Edit outage') : __('Create outage') }}</h1>
<p>{{ __('Bulletins appear immediately for all users with alert access, including users with limited device access. Use customer-facing information only.') }}</p>
<form method="post" action="{{ $item->exists ? route('csr.outages.update', $item->id) : route('csr.outages.store') }}">
    @csrf
    @if ($item->exists)
        @method('PUT')
        <input type="hidden" name="revision" value="{{ old('revision', $item->revision) }}">
    @endif
    <div class="row">
        <div class="form-group col-sm-4">
            <label for="severity">{{ __('Status') }}</label>
            <select class="form-control" name="severity" id="severity">
                @foreach (\DRP\CsrAlerts\Outage::TYPES as $value => $label)
                    <option value="{{ $value }}" @selected(old('severity', $item->severity) === $value)>{{ __($label) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-sm-8">
            <label for="area">{{ __('Affected areas') }}</label>
            <input class="form-control" name="area" id="area" maxlength="255" required placeholder="Carlton, TX; Hamilton, TX" value="{{ old('area', $item->area) }}">
        </div>
    </div>
    <div class="form-group">
        <label for="message">{{ __('Customer message') }}</label>
        <textarea class="form-control" name="message" id="message" rows="5" required maxlength="2000">{{ old('message', $item->message) }}</textarea>
    </div>
    <div class="row">
        @foreach (['starts_at' => 'Start', 'estimated_end' => 'Estimated restoration (optional)'] as $key => $label)
            <div class="form-group col-sm-6">
                <label for="{{ $key }}">{{ __($label) }} · {{ config('app.timezone') }}</label>
                <input class="form-control" type="datetime-local" id="{{ $key }}" name="{{ $key }}" @required($key === 'starts_at')
                    value="{{ old($key, $item->$key?->format('Y-m-d\TH:i')) }}">
            </div>
        @endforeach
    </div>
    <p class="help-block">{{ __('Only maintenance can start in the future. Resolve the bulletin manually when service returns.') }}</p>
    <button class="btn btn-primary" type="submit">{{ $item->exists ? __('Publish update') : __('Publish bulletin') }}</button>
    <a class="btn btn-link" href="{{ route('csr.outages.index') }}">{{ __('Cancel') }}</a>
</form>
@endsection
