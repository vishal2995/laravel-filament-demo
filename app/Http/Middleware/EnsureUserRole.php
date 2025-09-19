<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            // For Livewire/AJAX requests, return an error response instead of redirect
            if ($request->expectsJson() || $request->header('X-Livewire')) {
                abort(401, 'Unauthenticated.');
            }
            return redirect('/login');
        }
        
        if (!auth()->user()->hasRole($role)) {
            abort(403, 'Unauthorized. You do not have the required role.');
        }

        return $next($request);
    }
}
