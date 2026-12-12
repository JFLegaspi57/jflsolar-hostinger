<?php

namespace App\Http\Middleware;

use App\Support\NewsletterAuto;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * After a page has been sent to the visitor, sends the next small batch of an automatic newsletter
 * (NewsletterAuto::tick). It runs after the response, so visitors never wait for it.
 */
class SendNewsletters
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() >= 400) {
            return;
        }
        try {
            NewsletterAuto::tick();
        } catch (\Throwable $e) {
            Log::warning('[newsletter-auto] skipped: '.$e->getMessage());
        }
    }
}
