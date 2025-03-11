<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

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
    public function view(Request $request, $userId)
    {
        $data['user'] = User::with('get_country', 'favouriteLanguageData')->where('ID', $userId)->get()->first();
        $data['tokens'] = DB::table('oauth_access_tokens')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('user.view', $data);
    }
}
