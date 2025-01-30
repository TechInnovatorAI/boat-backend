<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\Admin;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  Admin List Page
	 */
	public function index(Request $request) {
		$currentUserId = Auth::user()->role;

		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$value = '';
			if (isset($value) and !empty($data['search']['value'])) {
				$value = $data['search']['value'];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = Admin::with('get_country')->where(function ($query) use ($value) {
				$query->where('first_name', 'like', "%{$value}%")
					->orWhere('last_name', 'like', "%{$value}%")
					->orWhere('email', 'like', "%{$value}%");
			})->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = Admin::with('get_country')->where(function ($query) use ($value) {
				$query->where('first_name', 'like', "%{$value}%")
					->orWhere('last_name', 'like', "%{$value}%")
					->orWhere('email', 'like', "%{$value}%");
			})->count();
			$data['offset'] = $params['offset'];

			$data['userRoleType'] = $currentUserId;

			return response($data, 200, []);
		}
		$data['userRoleType'] = $currentUserId;
		$data['countries'] = Country::get();

		return view('admin.index', $data);
	}

	function random_str(
		int $length = 64,
		string $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'
	): string {
		if ($length < 1) {
			throw new \RangeException("Length must be a positive integer");
		}
		$pieces = [];
		$max = mb_strlen($keyspace, '8bit') - 1;
		for ($i = 0; $i < $length; ++$i) {
			$pieces[] = $keyspace[random_int(0, $max)];
		}
		return implode('', $pieces);
	}

	public function store(Request $request) {
		if ($request->isMethod('post')) {
			$data = $request->all();
			$validator = Validator::make($data, [
				'firstName' => 'required',
				'lastName' => 'required',
				'email' => 'required',
			]);
			if ($validator->fails()) {
				return response()->json(['error' => $validator->errors()->first()], 200);
			}
			// $adminExists = Admin::where([['name', $request->name]])->count();

			// if ($adminExists > 0) {
			// 	return response()->json(['error' => $request->name . ' unit already exist!'], 200);
			// }
			$admin = new Admin();
			$admin->first_name = $data['firstName'];
			$admin->last_name = $data['lastName'];
			$admin->email = $data['email'];
			$admin->role = $data['role'];
			$admin->status = $data['status'];
			$admin->country = $data['country'];
			$admin->password = $this->random_str();
			$update = $admin->save();

			if ($update) {
				return response()->json(['msg' => 'Admin added successfully!'], 200);
			}
		}
	}

	public function manage(Request $request, $id) {
		if ($request->isMethod('post')) {
			$data = $request->all();
			$validator = Validator::make($data, [
				'firstName' => 'required',
				'lastName' => 'required',
				'email' => 'required',
			]);
			if ($validator->fails()) {
				return response()->json(['error' => $validator->errors()->first()], 200);
			}
			// $adminExists = Admin::where([['name', $request->name]])->where('id', '!=', $id)->count();
			// if ($adminExists > 0) {
			// 	return response()->json(['error' => $request->name . ' admin already exist!'], 200);
			// }
			$admin = Admin::find($id);
			$admin->first_name = $data['firstName'];
			$admin->last_name = $data['lastName'];
			$admin->email = $data['email'];
			$admin->role = $data['role'];
			$admin->status = $data['status'];
			$admin->password = $data['password'];
			$admin->country = $data['country'];
			$update = $admin->save();

			if ($update) {
				$admin = Admin::where('id', $id)->first();
				return response()->json(['msg' => 'Admin updated successfully!', 'data' => $admin], 200);
			}
		}
		$data['admin'] = Admin::find($id);
		$data['countries'] = Country::get();

		return view('admin.manage', $data);
	}
}
