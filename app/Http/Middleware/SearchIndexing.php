<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SearchIndexing
{
    public function handle(Request $request, Closure $next)
    {
        if (in_array($request->method(), ['GET', 'HEAD'], true) && $request->getHost() === 'www.webzy.co.in') {
            return redirect(\App\Support\Seo::url(ltrim($request->getRequestUri(), '/')), 301);
        }

        $response = $next($request);
        if ($request->is('admin', 'admin/*', 'login', 'register', 'forgot-password', 'reset-password', 'reset-password/*', 'clear-cache') || $response->getStatusCode() >= 400) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
