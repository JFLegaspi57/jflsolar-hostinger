<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds a Server-Timing header (numbers only) so the browser's developer tools show where the
 * server spends its time on each page: boot (PHP + Laravel start-up), app (everything after),
 * db (time and number of database queries). Used to keep the website fast.
 */
class ServerTiming
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);
        $boot = defined('LARAVEL_START') ? ($start - LARAVEL_START) * 1000 : 0;
        $q = 0;
        $qt = 0.0;
        DB::listen(function (QueryExecuted $e) use (&$q, &$qt) {
            $q++;
            $qt += $e->time;
        });

        $response = $next($request);

        $app = (microtime(true) - $start) * 1000;
        $response->headers->set('Server-Timing', sprintf('boot;dur=%.1f, app;dur=%.1f, db;dur=%.1f;desc="%d queries"', $boot, $app, $qt, $q));

        return $response;
    }
}
