<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $language = $request->cookie('visitor_language', 'en');

        if (!in_array($language, ['en', 'ar'], true)) {
            $language = 'en';
        }

        app()->setLocale($language);

        return $next($request);
    }
}
