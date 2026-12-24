<?php

namespace DRP\CsrAlerts;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RequireOutageDatabase
{
    public function handle(Request $request, Closure $next): Response
    {
        if (OutageDatabase::status() !== OutageDatabase::Ready) {
            return redirect()->route('plugin.settings', ['plugin' => PluginProvider::NAME]);
        }

        return $next($request);
    }
}
