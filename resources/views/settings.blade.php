<div class="container">
    <h1>{{ __('CSR Alerts') }}</h1>
    <div class="media">
        <div class="media-left">
            <img src="https://avatars.githubusercontent.com/u/13834451?s=192" alt=""
                class="media-object img-circle" width="72" height="72">
        </div>
        <div class="media-body">
            <dl>
                <dt>{{ __('Author') }}</dt>
                <dd><a href="{{ $author['homepage'] }}">{{ $author['name'] }}</a></dd>
                <dt>{{ __('Version') }}</dt>
                <dd>{{ $version }}</dd>
            </dl>
            <ul class="list-inline">
                <li><a href="{{ $sourceUrl }}">{{ __('Source on GitHub') }}</a></li>
                <li><a href="{{ $sponsorUrl }}">{{ __('GitHub Sponsors') }}</a></li>
                <li><a href="{{ $coffeeUrl }}">{{ __('Buy Me a Coffee') }}</a></li>
            </ul>
        </div>
    </div>
    <p>{{ __('On the dashboard, choose Edit Dashboard → Add Widgets → Alert Totals by Location.') }}</p>
    <p>{{ __('Use the widget settings to change its refresh interval.') }}</p>
</div>
