<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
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
        return view('user.show', ['user' => $user]);
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
        return view('user.create', [
            'roles' => $roles
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|max:20',
            'roles' => 'required'
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => md5($request->password),
        ]);

        $user->syncRoles($request->roles);
        $user->syncRoles($request->roles);

        return redirect('users.index')->with('success', 'User created successfully.');
    }

}
