<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CountryController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  Country List Page.
	 */
	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = [];
			if (isset($data['search']['value']) and !empty($data['search']['value'])) {
				$conditions = [['countries.name', 'like', "%{$data['search']['value']}%"]];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = Country::select('countries.*', 'regions.name as region_name', 'subregions.name as subregion_name')
			->join('regions', 'countries.region', '=', 'regions.id')
			->join('subregions', 'countries.subregion', '=', 'subregions.id')
			->where($conditions)
			->orderBy($params['orderColumn'], $params['orderDirection'])
			->limit($params['perpage'])
			->offset($params['offset'])
			->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = Country::where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		$data['user_id'] = auth()->user()->id;

		return view('country.index', $data);
	}
}
