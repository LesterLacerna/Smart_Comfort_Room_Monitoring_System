<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth('admin')->check()) {
            return redirect('/login')
                ->with('error', 'Access denied! Admins only.');
        }

        return $next($request);
    }
}