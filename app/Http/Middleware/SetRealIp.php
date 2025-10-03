<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetRealIp
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->server->add(['REMOTE_ADDR' => request()->header('X-Real-IP')]);

        return $next($request);
    }
}
