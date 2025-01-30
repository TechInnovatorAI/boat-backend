<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DatabaseController extends Controller {

	public function __construct() {
		$this->middleware('auth');
	}

	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('post')) {
			$data['tableData'] = DB::select('DESCRIBE ' . $request->table_name);
			$data['tableCount'] = DB::select('SELECT COUNT(*) FROM ' . $request->table_name);

			return response($data, 200, []);
		}

		$data['tables'] = DB::select('SHOW TABLES');

		return view('database.index', $data);
	}
}
