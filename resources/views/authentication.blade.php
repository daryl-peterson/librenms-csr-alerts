@if (isset($errors) && $errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif
<p>{{ $hasDatabaseAuth ? __('CSR Alerts uses its own saved login.') : __('Using the shared PLUGIN_DB defaults.') }}
    {{ __('Use the same database as Device Backups. Saving here changes only CSR Alerts.') }}</p>
<details style="margin-bottom:14px" @if ($databaseStatus === \DRP\CsrAlerts\OutageDatabase::Missing || $databaseStatus === \DRP\CsrAlerts\OutageDatabase::Unavailable) open @endif>
    <summary style="cursor:pointer;font-weight:bold">{{ __('Database authentication') }}</summary>
    <form method="post" action="{{ route('csr.database.credentials') }}" style="padding-top:12px">
        @csrf
        <div class="row">
            @foreach (['host' => 'Host', 'port' => 'Port', 'database' => 'Database', 'username' => 'Username'] as $key => $label)
                <div class="form-group col-sm-6">
                    <label for="csr-db-{{ $key }}">{{ __($label) }}</label>
                    <input id="csr-db-{{ $key }}" class="form-control" name="{{ $key }}" required
                        value="{{ old($key, $databaseFields[$key] ?? '') }}" type="{{ $key === 'port' ? 'number' : 'text' }}">
                </div>
            @endforeach
        </div>
        <div class="form-group">
            <label for="csr-db-password">{{ __('Password') }}</label>
            <input id="csr-db-password" class="form-control" type="password" name="password" required autocomplete="new-password">
            <span class="help-block">{{ __('Enter the password each time you save. Stored passwords are never displayed.') }}</span>
        </div>
        <button class="btn btn-primary" type="submit">{{ __('Test and Save Settings') }}</button>
    </form>
</details>
