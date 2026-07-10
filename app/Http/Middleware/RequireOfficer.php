<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequireOfficer
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check() || ! (Auth::user()->isOfficer() || Auth::user()->isAdmin())) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Forbidden'], 403);
            }
            abort(403, 'Officer access required.');
        }

        return $next($request);
    }
}
