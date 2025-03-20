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
        $roles = Role::get();
        return view('user.role-permission.role.index', [
                'roles' => $roles]
        );
    }

    public function create()
    {
        $teams = Team::get();
        return view('user.role-permission.role.create', [
                'teams' => $teams]
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:roles,name'
            ],
            'team_id' => 'required',
        ]);

        Role::create([
            'name' => $request->name,
            'team_id' => $request->team_id
        ]);

        return redirect('roles')->with('status', 'Role created successfully');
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
        $roleTeams = DB::table('team_has_roles')
            ->where('team_has_roles.role_id', $role->id)
            ->pluck('team_has_roles.team_id', 'team_has_roles.team_id')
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

        return view('user.role-permission.role.add-permissions', [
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