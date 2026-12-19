<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Admin
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user() && $request->user()->isAdmin(), 403);

        abort_unless($request->user()->hasVerifiedEmail(), 403, 'Verify your email before using the admin controls.');

        return $next($request);
    }
}
