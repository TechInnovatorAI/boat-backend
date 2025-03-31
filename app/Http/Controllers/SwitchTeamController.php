<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Session;
use App\Models\Team;


class SwitchTeamController extends Controller
{
    public function __invoke(Team $team)
    {

        /* --- TO IMPLEMENT CLEARING OF CACHE ---

        // Clear cache for a team when permissions are updated
        Cache::forget('spatie.permission.cache.' . $team->id);

        // Clear cache for a specific user's permissions within a team
        Cache::forget('spatie.permission.cache.' . $team->id . '.' . $user->id);

        */
        // Current authenticated user
        $user = auth()->user();

        // Update current team in the database
        $user->update(['current_team_id' => $team->id]);

        // Update session with new team ID
        Session::put('team_id', $team->id);

        // Set permissions for the new team
        setPermissionsTeamId($team->id);

        // retrieve all permissions for user in current team
        $permissions = $user->permissions->pluck('name');

        // Store permissions in session
        Session::put('permissions', $permissions);

        return to_route('dashboard');
    }

    /**
     * Display a listing of a users teams for use in the navbar.
     */

    public function showSwitcher()
    {
        // Get the current user
        $user = auth()->user();
        // Get all the team_id values associated with the user's roles
        $teamIds = Role::whereIn('id', $user->roles->pluck('id'))
            ->pluck('team_id')
            ->unique(); // Make sure the team IDs are unique (in case of duplicate roles)

        // Retrieve the team details based on the team_ids
        $teams = Team::whereIn('id', $teamIds)->get();
        DB::table('teams')
            ->where('model_has_roles.model_id', $user->id)
            ->pluck('team_id')
            ->unique();
        dd($teams);
        view()->share('userTeams', $teams); // Share the teams with all views

        // Pass the teams to the view
        // return view('user.team_switcher', compact('teams'));
    }
}
