<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class Localization
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->getPreferredLanguage()
            ?? $request->header('accept-language')
            ?? $request->header('locale')
            ?? 'en';

        App::setLocale(substr($locale, 0, 2));

        return $next($request);
    }
}
