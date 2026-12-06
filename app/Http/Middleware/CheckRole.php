<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Check if user is logged in
        if (!auth()->check()) {
            return redirect('login');
        }

        $user = auth()->user();

        // 2. Check if user's role is in the allowed roles list
        // Usage: ->middleware('role:admin') or ->middleware('role:admin,staff')
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. If role not matched, abort with 403 Forbidden
        abort(403, 'UNAUTHORIZED ACCESS: You do not have permission to view this page.');
    }
}