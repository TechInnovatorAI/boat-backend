<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $teams = Team::all();
        $permissions = Permission::all();

//        $role = Role::findOrFail(1);
//        $rolePermission = $role->permissions;
//        dd($rolePermission);

        $teamNames = $teams->mapToGroups(function ($item, $key) {
            return [$item['id'] => $item['name']];
        })->toArray();
        return view('admin.user.role-permission.role.index', [
                'roles' => $roles,
                'teams' => $teams,
                'teamNames' => $teamNames
            ]
        );
    }

    public function create($id)
    {

        $team = Team::findOrFail($id);
        $id = $team->id;
        return view('user.role-permission.role.create', [
                'team' => $team,
                'id' => $id,
            ]
        );
    }

    public function store(Request $request, Team $id)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:roles,name'
            ],
            'team_id' => 'required',
        ]);
        $team = Team::findOrFail($request->team_id);
        $teamId = $team->id;

        Role::create([
            'name' => $request->name,
            'team_id' => $teamId
        ]);

        return redirect('teams')->with('status', 'Role created successfully');
    }

    public function show(Role $role)
    {
        $permissions = Permission::get();
        $teams = Team::where('id', $role->team_id)->get();

        return view('user.role-permission.role.show', [
            'role' => $role,
            'permissions' => $permissions,
            'teams' => $teams

        ]);
    }

    public function edit(Role $role)
    {
        $teams = Team::get();
        $roleTeams = DB::table('roles')
            ->where('roles.id', $role->id)
            ->pluck('roles.team_id', 'roles.team_id')
            ->all();
        return view('user.role-permission.role.edit', [
            'role' => $role,
            'teams' => $teams,
            'roleTeams' => $roleTeams
        ]);
    }

    public function update(Request $request, Role $role, Team $roleTeams)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:roles,name,' . $role->id
            ],
            'team_id' => [
                'required',
                'string',
                'exists:teams,id'
            ],
        ]);

        $role->update([
            'name' => $request->name,
            'team_id' => $request->team_id
        ]);

        return redirect('roles')->with('status', 'Role updated successfully');
    }

    public function destroy($roleId)
    {
        $role = Role::find($roleId);
        $role->delete();
        return redirect('roles')->with('status', 'Role successfully deleted');
    }

    public function addPermissionToRole($roleId)
    {
        $permissions = Permission::get();
        $role = Role::findOrFail($roleId);
        $rolePermissions = DB::table('role_has_permissions')
            ->where('role_has_permissions.role_id', $role->id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('admin.user.role-permission.role.add-permissions', [
            'role' => $role,
            'permissions' => $permissions,
            'rolePermissions' => $rolePermissions
        ]);
    }

    public function givePermissionToRole(Request $request, $roleId)
    {
        $request->validate([
            'permission' => 'required',
        ]);

        $role = Role::findOrFail($roleId);
        $role->syncPermissions($request->permission);

        return redirect()->back()->with('status', 'Permissions given successfully');
    }

}