<div class="container-fluid">
    <div>
        <div class="col-xs-12 col-lg-6">
            <section class="panel panel-default" aria-labelledby="csr-alerts-settings-title">
                <div class="panel-heading">
                    <div id="csr-alerts-settings-title">@include("csr-alerts::navigation")</div>
                </div>
                <div class="panel-body">
                    <ul class="list-inline">
                        <li><a href="https://daryl-peterson.github.io/librenms-csr-alerts/" target="_blank" rel="noopener noreferrer">{{ __('Project homepage') }}</a></li>
                        <li><a href="https://daryl-peterson.github.io/librenms-csr-alerts/guide.html" target="_blank" rel="noopener noreferrer">{{ __('Setup guide') }}</a></li>
                        <li><a href="{{ $sourceUrl }}">{{ __('Source on GitHub') }}</a></li>
                        <li><a href="{{ $sponsorUrl }}">{{ __('GitHub Sponsors') }}</a></li>
                    </ul>
                    <p>{{ __('Choose Edit Dashboard → Add Widgets to add Active Outage Bulletins or Alert Totals by Location.') }}</p>
                    <p style="margin-bottom: 0;">{{ __('Use the widget settings to change its refresh interval.') }}</p>
                </div>
            </section>
            <section id="database-settings" class="panel panel-default" style="scroll-margin-top:75px">
                <div class="panel-heading"><h2 class="panel-title">{{ __('Database Settings') }}</h2></div>
                <div class="panel-body">@include('csr-alerts::database')</div>
            </section>
            <section class="panel panel-default">
                <div class="panel-heading">
                    <h2 class="panel-title">{{ __('Device dependencies') }}</h2>
                </div>
                <div class="panel-body">
                    <p>{{ __('A child device is unreachable when all its configured parents are down. Devices without parents are always included.') }}</p>
                    <form method="post" action="{{ route('csr.database.dependencies') }}">
                        @csrf
                        @foreach ([
                            'respect_dependencies' => __('Respect device dependencies in dashboard totals'),
                            'hide_unreachable' => __('Hide unreachable child devices in the linked alert list'),
                        ] as $key => $label)
                            <div class="checkbox">
                                <label>
                                    <input type="hidden" name="settings[{{ $key }}]" value="0">
                                    <input type="checkbox" name="settings[{{ $key }}]" value="1" @checked($dependencies[$key])>
                                    {{ $label }}
                                </label>
                            </div>
                        @endforeach
                        <button class="btn btn-primary" type="submit">{{ __('Save settings') }}</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
