<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds a Server-Timing header (numbers only) so the browser's developer tools show where the
 * server spends its time on each page: boot (PHP + Laravel start-up), route (session, middleware
 * up to the page's controller), ctrl (controller until the first view), view (rendering the page),
 * db (time and number of database queries), plus whether OPcache is on and how many Blade views
 * had to be compiled for this request. Used to keep the website fast.
 */
class ServerTiming
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);
        $boot = defined('LARAVEL_START') ? ($start - LARAVEL_START) * 1000 : 0;
        $q = 0;
        $qt = 0.0;
        $routed = null;
        $firstView = null;
        DB::listen(function (QueryExecuted $e) use (&$q, &$qt) {
            $q++;
            $qt += $e->time;
        });
        Event::listen(RouteMatched::class, function () use (&$routed) {
            $routed ??= microtime(true);
        });
        Event::listen('creating: *', function () use (&$firstView) {
            $firstView ??= microtime(true);
        });
        $viewsDir = storage_path('framework/views');
        $before = microtime(true) - 1;

        $response = $next($request);

        $end = microtime(true);
        $routed ??= $start;
        $firstView ??= $end;
        $compiled = 0;
        foreach ((array) @glob($viewsDir.'/*.php') as $f) {
            if (@filemtime($f) >= (int) $before) {
                $compiled++;
            }
        }
        $opc = function_exists('opcache_get_status') && is_array($s = @opcache_get_status(false)) && ($s['opcache_enabled'] ?? false) ? 'on' : 'off';
        $response->headers->set('Server-Timing', sprintf(
            'boot;dur=%.1f, route;dur=%.1f, ctrl;dur=%.1f, view;dur=%.1f, app;dur=%.1f, db;dur=%.1f;desc="%d queries", opcache;desc="%s", views;desc="%d compiled"',
            $boot, ($routed - $start) * 1000, ($firstView - $routed) * 1000, ($end - $firstView) * 1000, ($end - $start) * 1000, $qt, $q, $opc, $compiled
        ));

        return $response;
    }
}
