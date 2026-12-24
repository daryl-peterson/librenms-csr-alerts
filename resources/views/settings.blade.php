<div class="container-fluid">
    <div class="row">
        <div class="col-xs-12 col-lg-6">
            <section class="panel panel-default" aria-labelledby="csr-alerts-settings-title">
                <div class="panel-heading" style="padding: 14px 22px;">
                    <h1 id="csr-alerts-settings-title" class="panel-title"><strong>{{ __('CSR Alerts') }}</strong> » {{ __('Plugin') }}</h1>
                </div>
                <div class="panel-body">
                    <div style="display: flex; align-items: flex-start; gap: 15px; flex-wrap: wrap; margin-bottom: 16px;">
                        <img src="https://avatars.githubusercontent.com/u/13834451?s=400&amp;u=ff8417db6126da8d9ff82822ea0be5897ad744b3&amp;v=4"
                            alt="" width="110" height="110"
                            style="display: block; flex: 0 0 110px; border-radius: 50%; object-fit: cover;"
                            referrerpolicy="no-referrer">
                        <div style="min-width: 0;">
                            <strong>{{ __('Author') }}</strong> : <a href="{{ $author['homepage'] }}">{{ $author['name'] }}</a><br>
                            <strong>{{ __('Version') }}</strong> : {{ $version }}
                            <div style="margin-top: 4px;">
                                <strong>{{ __('Buy Me Coffee') }}</strong> :
                                <a href="{{ $coffeeUrl }}" target="_blank" rel="noopener noreferrer" style="display: block; margin-top: 6px;">
                                    <img src="https://cdn.buymeacoffee.com/buttons/default-orange.png"
                                        alt="{{ __('Buy Me a Coffee') }}" height="41" width="174">
                                </a>
                            </div>
                        </div>
                    </div>
                    <ul class="list-inline">
                        <li><a href="{{ $sourceUrl }}">{{ __('Source on GitHub') }}</a></li>
                        <li><a href="{{ $sponsorUrl }}">{{ __('GitHub Sponsors') }}</a></li>
                    </ul>
                    <p>{{ __('On the dashboard, choose Edit Dashboard → Add Widgets → Alert Totals by Location.') }}</p>
                    <p style="margin-bottom: 0;">{{ __('Use the widget settings to change its refresh interval.') }}</p>
                </div>
            </section>
            <section class="panel panel-default">
                <div class="panel-heading">
                    <h2 class="panel-title">{{ __('Device dependencies') }}</h2>
                </div>
                <div class="panel-body">
                    <p>{{ __('A child device is unreachable when all its configured parents are down. Devices without parents are always included.') }}</p>
                    <form method="post" action="{{ route('plugin.update', ['plugin' => 'csr-alerts']) }}">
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
