<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureHrApproved
{
    public function handle(Request $request, Closure $next)
    {
        $u = auth()->user();
        if (!$u) return redirect('/login');

        if ($u->role === 'hr' && $u->status !== 'approved') {
            auth()->logout();
            return redirect('/login')->with('error', 'HR approval pending. Admin approval required.');
        }

        return $next($request);
    }
}
