<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Only check for customers
        if ($user && $user->isCustomer() && !$user->profile_completed) {
            // Allow access to profile page and logout
            if (!$request->routeIs('profile', 'profile.update', 'logout')) {
                return redirect()->route('profile')
                    ->with('error', 'Please complete your profile before accessing applications.');
            }
        }

        return $next($request);
    }
}
