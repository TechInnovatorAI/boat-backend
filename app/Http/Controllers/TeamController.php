<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;

// use Couchbase\Role;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();
        $roles = Role::all();
        $groupedRoles = $roles->mapToGroups(function ($item, $key) {
            return [$item['team_id'] => $item['name']];
        })->toArray();
        return view('admin.user.team.index', [
            'teams' => $teams,  // debug: name "$teams" was returning no data in array
            'roles' => $roles,
            'groupedRoles' => $groupedRoles,
        ]);
    }

    public function create()
    {
        return view('user.team.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:teams,name',
            'description' => 'required|string'
        ]);

        Team::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect('teams')->with('status', 'Team created successfully');
    }

    public function show($id)
    {
        $team = Team::findOrFail($id);
        $roles = Role::where('team_id', $id)->get();
        
        return view('admin.user.team.show', [
                'team' => $team,
                'roles' => $roles
            ]
        );
    }

    public function edit(Team $team)
    {
        return view('admin.user.team.edit', [
            'team' => $team
        ]);
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:teams,name,' . $team->id,
            ],
            'description' => 'required|string'
        ]);

        $team->update([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return redirect('teams')->with('status', 'Team updated successfully');
    }

    public function destroy($teamId)
    {
        $team = Team::find($teamId);
        $team->delete();
        return redirect('teams')->with('status', 'Team successfully deleted');
    }

    // DELETE addROlesToTeam as It makes no sense
    // roles are createa and assigned to team
    // Re-use existing create role functionality
    // and index on team id
    public function addRolesToTeam($teamId)
    {
//        $teamRoles2 = Role::where('team_id', $teamid)->all();
//        $roles = Role::get();
        $team = Team::findOrFail($teamId);
        $teamRolesId = DB::table('roles')
            ->where('roles.team_id', $team->id)
            ->pluck('roles.id', 'roles.id')
            ->all();
        $teamRoleNames = DB::table('roles')
            ->where('roles.team_id', $team->id)
            ->pluck('roles.name', 'roles.name')
            ->all();
//        dd($teamRolesNames, $teamRolesId);
        $teamRoles = DB::table('roles')->whereIn('id', $teamRolesId)->get();

        return view('admin.user.team.add-roles', [
            'team' => $team,
            //          'roles' => $roles,
            'teamRoles' => $teamRoles,
            'teamRoleNames' => $teamRolesName,

        ]);
    }

    public function giveRoleToTeam(Request $request, $teamId)
    {
        $request->validate([
            'role' => 'required',
        ]);

        $team = Team::findOrFail($teamId);
        $team->syncChanges($request->role);

        return redirect()->back()->with('status', 'Role added successfully');
    }

}
