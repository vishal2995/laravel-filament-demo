<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user has admin role
        if (!auth()->user()->hasRole('admin')) {
            // Clear all session data and cache
            Session::flush();
            auth()->logout();
                
            Notification::make()
                ->title('Access denied! Only admins can access this panel.')
                ->danger()->send();
                
            return redirect()->route('filament.admin.auth.login');
        }
        
        // Show admin login success message only once
        if (auth()->user()->hasRole('admin') && !Session::has('admin_welcome_shown')) {
            Notification::make()
                ->title('Admin Login Successfully.')
                ->success()->send();
                
            // Mark that welcome message has been shown
            Session::put('admin_welcome_shown', true);
        }

        return $next($request);
    }
}
