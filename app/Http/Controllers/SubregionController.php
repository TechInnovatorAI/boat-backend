<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\Subregion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubregionController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  Subregion List Page.
	 */
	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = [];
			if (isset($data['search']['value']) and !empty($data['search']['value'])) {
				$conditions = [['subregions.name', 'like', "%{$data['search']['value']}%"]];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = Subregion::select('subregions.*', 'regions.name as region_name')
			->join('regions', 'subregions.region', '=', 'regions.id')
			->where($conditions)
			->orderBy($params['orderColumn'], $params['orderDirection'])
			->limit($params['perpage'])
			->offset($params['offset'])
			->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = Subregion::where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		$data['user_id'] = auth()->user()->id;

		return view('subregion.index', $data);
	}
}
