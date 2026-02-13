<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class APILocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($locale = $request->header('Accept-Language')) {
            // Set the application locale to the one in the 'Accept-Language' header
            App::setLocale($locale);
        } else {
            // If the 'Accept-Language' header is not present, set to default locale
            App::setLocale(config('app.locale'));
        }

        return $next($request);
    }
}
