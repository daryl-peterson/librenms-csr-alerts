<div class="container-fluid">
    <div>
        <div class="col-xs-12 col-lg-6">
            <section class="panel panel-default" aria-labelledby="csr-alerts-plugin-title">
                <div class="panel-heading">
                    <div id="csr-alerts-plugin-title">@include("csr-alerts::navigation")</div>
                </div>
                <div class="panel-body">
                    <div style="display: flex; align-items: flex-start; gap: 15px; flex-wrap: wrap; margin-bottom: 15px;">
                        <img src="https://avatars.githubusercontent.com/u/13834451?s=400&amp;u=ff8417db6126da8d9ff82822ea0be5897ad744b3&amp;v=4"
                            alt="" width="110" height="110"
                            style="display: block; flex: 0 0 110px; border-radius: 50%; object-fit: cover;"
                            referrerpolicy="no-referrer">
                        <div style="min-width: 0;">
                            <strong>{{ __('Author') }}</strong> : {{ $author['name'] }}<br>
                            <strong>{{ __('Version') }}</strong> : v{{ $version }}
                            <div style="margin-top: 4px;">
                                <strong>{{ __('Buy Me Coffee') }}</strong> :
                                <a href="{{ $coffeeUrl }}" target="_blank" rel="noopener noreferrer" style="display: block; margin-top: 6px;">
                                    <img src="https://cdn.buymeacoffee.com/buttons/default-orange.png"
                                        alt="{{ __('Buy Me a Coffee') }}" height="41" width="174">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
