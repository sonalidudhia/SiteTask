<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsObserver
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isObserver()) {
            return $next($request);
        }

        abort(403, 'Unauthorized access to observer panel.');
    }
}
