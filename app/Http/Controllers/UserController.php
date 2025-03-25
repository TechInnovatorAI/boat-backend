<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\Country;
use App\Models\Language;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  User List Page.
     */
    public function index(Request $request)
    {
        if ($request->ajax() and $request->isMethod('get')) {
            $data = $request->all();
            $conditions = [];
            $value = '';
            if (isset($value) and !empty($data['search']['value'])) {
                $value = $data['search']['value'];
            }
            // Pagination Parameters
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = User::with('get_country')
                ->where('role', 0)
                ->where(function ($query) use ($value) {
                    $query->where('title', 'like', "%{$value}%")
                        ->orWhere('first_name', 'like', "%{$value}%")
                        ->orWhere('last_name', 'like', "%{$value}%")
                        ->orWhere('email', 'like', "%{$value}%")
                        ->orWhereHas('get_country', function ($q) use ($value) {
                            $q->where('name', 'like', "%{$value}%");
                        });
                })->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            // dd($data['data']->toArray());
            $data['recordsFiltered'] = $data['recordsTotal'] = User::with('get_country')
                ->where('role', 0)
                ->where(function ($query) use ($value) {
                    $query->where('title', 'like', "%{$value}%")
                        ->orWhere('first_name', 'like', "%{$value}%")
                        ->orWhere('last_name', 'like', "%{$value}%")
                        ->orWhere('email', 'like', "%{$value}%")
                        ->orWhereHas('get_country', function ($q) use ($value) {
                            $q->where('name', 'like', "%{$value}%");
                        });
                })->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, [])->with($data);
        }
        $users = User::orderBy('last_name', 'asc')->paginate(100);

        return view('user.index', [
            'users' => $users
        ]);
    }

    /**
     *  User View Page.
     */
    public function show($id)
    {
        $user = User::findorFail($id);
        $userRoleId = DB::table('model_has_roles')
            ->where('model_has_roles.model_id', $id)
            ->pluck('model_has_roles.role_id', 'model_has_roles.role_id')
            ->all();
        $roles = DB::table('roles')->whereIn('id', $userRoleId)->get();
//        $team = User::setPermissionsTeamId($id->get('current_team_id'));
        $permissionRoleId = DB::table('model_has_permissions')
            ->where('model_has_permissions.model_id', $id)
            ->pluck('model_has_permissions.permission_id', 'model_has_permissions.permission_id')
            ->all();
        $permissions = DB::table('permissions')->whereIn('id', $permissionRoleId)->get();

        return view('user.show', [
            'user' => $user,
            'userRoleId' => $userRoleId,
            'roles' => $roles,
            'permissions' => $permissions
        ]);
    }

    public function create()
    {


        $countries = Country::all();
        $languages = Language::all();
//        $roles = Role::pluck('name', 'name')->all();
        $roles = Role::all();
        $teams = Team::all();

        return view('user.create', [
            'roles' => $roles,
            'countries' => $countries,
            'languages' => $languages,
            'teams' => $teams
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|max:20',
            'country_id' => 'required|integer|exists:countries,id',
            'language_id' => 'required|integer|exists:languages,id',
            'roles' => 'required',
            'current_team_id' => 'required|integer|exists:teams,id',
        ]);

        $user = User::create(
            [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => md5($request->password),
                'country_id' => $request->country_id,
                'language_id' => $request->language_id,
                'current_team_id' => $request->current_team_id
            ]);

        // Set the team ID for Spatie's multi-team support
        setPermissionsTeamId($request->get('current_team_id'));

        // Assign the role to the user
        $user->syncRoles($request->roles);

        // Retrieve the role(s) and assign their permissions to the user
        $roles = Role::whereIn('name', (array)$request->roles)->where('team_id', $request->current_team_id)->get();

        foreach ($roles as $role) {
            $user->syncPermissions($role->permissions); // Assign all permissions from the role
        }

        return redirect('/users/' . $user->id)->with('success', 'User created successfully.')->with($validated);
    }

    public function addRoleToUser($id)
    {
        $user = User::findorFail($id);
        $roles = Role::get(); // Get all roles
        $teams = Team::all(); // Get all teams

        $userRoles = DB::table('model_has_roles')
            ->where('model_has_roles.model_id', $id)
            ->pluck('model_has_roles.role_id', 'model_has_roles.role_id')
            ->toArray();

        $userTeams = DB::table('model_has_roles')
            ->where('model_has_roles.model_id', $id)
            ->pluck('model_has_roles.team_id', 'model_has_roles.team_id')
            ->toArray();

        return view('user.add-roles', [
            'user' => $user,
            'roles' => $roles,
            'teams' => $teams,
            'userRoles' => $userRoles,
            'userTeams' => $userTeams
        ]);
    }

    public function giveRoleToUser(Request $request, User $id)
    {
        $user = $id;

        $validated = $request->validate([
            'team_id' => 'required|array', // Ensure team_id is an array
            'team_id.*' => 'integer|exists:teams,id', // Validate each team ID
            'roles' => 'required|array', // Ensure roles are an array
//            'roles.*' => 'string|exists:roles,id', // Validate each role name
        ]);


        // Loop through each selected team and assign roles
        foreach ($request->team_id as $teamId) {
            // Set team ID for Spatie's multi-team support
            setPermissionsTeamId($teamId);

            // Clear existing roles for the team to avoid conflicts
            $user->syncRoles([]);

            // Flatten the roles array for this team and ensure it's only a simple array of role names
            $rolesForTeam = array_key_exists($teamId, $request->roles) ? $request->roles[$teamId] : [];

            // Assign roles to the user for this team
            if (!empty($rolesForTeam)) {
                // Get the roles for the current team
                $roles = Role::whereIn('name', $rolesForTeam)
                    ->where('team_id', $teamId)
                    ->get();

                // Assign roles and their permissions for this team
                foreach ($roles as $role) {
                    $user->assignRole($role);
                    $user->syncPermissions($role->permissions);  // Assign all permissions from the role
                }
            }
        }

        // Redirect after roles and permissions have been updated
        return redirect('/users/' . $user->ID)
            ->with('success', 'Roles successfully assigned.')
            ->with($validated);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $userRoles = $user->roles->pluck('name', 'name')->all();
        $countries = Country::all();
        $languages = Language::all();

        return view('user.edit', [
            'user' => $user,
            'userRoles' => $userRoles,
            'countries' => $countries,
            'languages' => $languages
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'title' => 'string|nullable|max:255',
            'first_name' => 'string|nullable|max:255',
            'last_name' => 'string|nullable|max:255',
            'display_name' => 'string|nullable|max:255',
            'dob' => 'nullable|date',
            'country_id' => 'required|exists:countries,id',
            'gender' => 'string|nullable|in:male,female',
            'language_id' => 'required|integer|exists:languages,id',
        ]);

//        dd($user);

        $validated = $request->all();
        $user->update($validated);

        return redirect('/users' . $user->id)->with([
            'status' => 'User updated successfully'
        ]);

    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect('/users')->with('status', 'User deleted successfully.');
    }

}
