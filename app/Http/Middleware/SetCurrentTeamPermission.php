<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;

class SetCurrentTeamPermission
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        
        if (auth()->check()) {
            // Ensure session has a valid team ID
            $teamId = session('current_team_id', auth()->user()->current_team_id);

            if ($teamId) {
                app(PermissionRegistrar::class)->setPermissionsTeamId($teamId);
            }
        }

        return $next($request);
    }
}