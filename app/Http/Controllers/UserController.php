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
        $team = User::setPermissionsTeamId($id->get('current_team_id'));
        dd($team);
        return view('user.show', ['user' => $user]);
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
                'language_id' => $request->language_id
            ]);

//        $x = $request->roles;
        //      dd($x);
        // $role = Role::where(['name' => $request->roles])->first();

//        $role = Role::where(['name' => 'role'])->first();
        // dd($role);
        /*
        $rolesz = $request->roles;
        dd($rolesz);
        */
        // $role = Role::findByName('$request');
        setPermissionsTeamId($request->get('current_team_id'));
        
        $user->assignRole($request->roles);


//        $user->syncRoles($request->roles);

        return redirect('/users/' . $user->id)->with('success', 'User created successfully.')->with($validated);
    }

    public function addRolesToUser($id)
    {
        $roles = Role::get();
        $user = User::findorFail($id);
        $userRoles = DB::table('model_has_roles')
            ->where('model_has_roles.user_id', $id)
            ->pluck('model_has_roles.role_id', 'model_has_roles.role_id')
            ->all();

        return view('user.add-roles', [
            'user' => $user,
            'roles' => $roles,
            'userRoles' => $userRoles

        ]);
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
        //     dd($validated);
        $user->update($validated);
        /*        $user->update([
                    'title' => $request->title,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'display_name' => $request->display_name,
                    'dob' => $request->dob,
                    'country_id' => $request->country_id,
                    'gender' => $request->gender,
                    'language_id' => $request->language_id,
                ]);
        */
        return redirect('/users' . $user->id)->with([
            'status' => 'User updated successfully'
        ]);

//        return redirect('/users/' . $user->id)->with('success', 'User created successfully.')->with($validated);

        /*
         $users = User::orderBy('last_name', 'asc')->paginate(100);

                return redirect('user.index', [
                    'users' => $users,
                ])->with('status', 'User updated successfully');
        */
    }

}
