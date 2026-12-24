<section style="margin-bottom:16px;">
    @include('csr-alerts::authentication')
    @if (session('csr_success'))
        <div class="alert alert-success" role="status">{{ session('csr_success') }}</div>
    @elseif (session('csr_error'))
        <div class="alert alert-warning" role="alert">{{ session('csr_error') }}</div>
    @else
        <p><strong>{{ __($databaseStatus->value) }}</strong></p>
    @endif
    @if ($databaseStatus === \DRP\CsrAlerts\OutageDatabase::Pending)
        <p>{{ __('Back up both databases first. Upgrading applies only CSR Alerts migrations and copies existing bulletins to the plugin database. Original records are retained.') }}</p>
    @endif
    <form method="post" action="{{ route('csr.database.test') }}">
        @csrf
        <button class="btn btn-default" type="submit">{{ __('Test Migrations') }}</button>
        @if ($databaseStatus === \DRP\CsrAlerts\OutageDatabase::Pending)
            <button class="btn btn-primary" type="submit" formaction="{{ route('csr.database.upgrade') }}">{{ __('Run Database Upgrade') }}</button>
        @endif
    </form>
    <p class="help-block">{{ __('Test Migrations checks the connection, migration history and outage table without changing data.') }}</p>
</section>
