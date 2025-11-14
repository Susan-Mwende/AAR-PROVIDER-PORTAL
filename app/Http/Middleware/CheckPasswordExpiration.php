<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;

class CheckPasswordExpiration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        // Skip password expiration check for these routes
        $skipRoutes = [
            'password.request',
            'password.email',
            'password.reset',
            'password.update',
            'logout',
            'password.expired',
            'password.update-expired',
        ];

        if ($user && 
            !in_array(Route::currentRouteName(), $skipRoutes) &&
            $user->password_expires_at && 
            $user->password_expires_at->isPast()) {
            
            return redirect()->route('password.expired');
        }

        return $next($request);
    }
}
