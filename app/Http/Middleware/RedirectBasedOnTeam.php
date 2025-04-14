<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnTeam
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Assuming each user has a 'team' relationship and 'name' field in the team model
        if ($user->team && $user->team->name === 'Administration') {
            return redirect('/admin/dashboard'); // Admin portal

            return $next($request);
        }
        return redirect('/user/dashboard'); // Regular user portal
    }
}
