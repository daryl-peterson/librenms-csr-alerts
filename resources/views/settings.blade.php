<div class="container-fluid">
    <div class="row">
        <div class="col-xs-12 col-lg-6">
            <section class="panel panel-default" aria-labelledby="csr-alerts-settings-title">
                <div class="panel-heading">
                    <h1 id="csr-alerts-settings-title" class="panel-title">{{ __('CSR Alerts') }}</h1>
                </div>
                <div class="panel-body">
                    <div style="display: flex; align-items: flex-start; gap: 16px; margin-bottom: 16px;">
                        <img src="https://avatars.githubusercontent.com/u/13834451?s=400&amp;u=ff8417db6126da8d9ff82822ea0be5897ad744b3&amp;v=4"
                            alt="" width="72" height="72"
                            style="display: block; flex: 0 0 72px; border-radius: 50%; object-fit: cover;"
                            referrerpolicy="no-referrer">
                        <div style="min-width: 0;">
                            <dl style="display: grid; grid-template-columns: max-content minmax(0, 1fr); gap: 4px 12px; margin-bottom: 10px;">
                                <dt>{{ __('Author') }}</dt>
                                <dd><a href="{{ $author['homepage'] }}">{{ $author['name'] }}</a></dd>
                                <dt>{{ __('Version') }}</dt>
                                <dd>{{ $version }}</dd>
                            </dl>
                            <ul class="list-inline" style="margin-bottom: 0;">
                                <li><a href="{{ $sourceUrl }}">{{ __('Source on GitHub') }}</a></li>
                                <li><a href="{{ $sponsorUrl }}">{{ __('GitHub Sponsors') }}</a></li>
                                <li><a href="{{ $coffeeUrl }}">{{ __('Buy Me a Coffee') }}</a></li>
                            </ul>
                        </div>
                    </div>
                    <p>{{ __('On the dashboard, choose Edit Dashboard → Add Widgets → Alert Totals by Location.') }}</p>
                    <p style="margin-bottom: 0;">{{ __('Use the widget settings to change its refresh interval.') }}</p>
                </div>
            </section>
        </div>
    </div>
</div>
