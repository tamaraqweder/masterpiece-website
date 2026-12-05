<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $language = $request->cookie('visitor_language', 'en');

        if (!in_array($language, ['en', 'ar'], true)) {

            $language = 'en';

        }

        App::setLocale($language);

        return $next($request);
    }
}