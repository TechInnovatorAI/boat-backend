<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\MasterAssay;
use App\Models\User;
use App\Models\ResultMasterAssay;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ResultMasterAssayController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  ResultMasterAssay List Page.
	 */
	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = array();
			$condition1 = array();
			$condition2 = array();
			if (isset($data['columns'][0]['search']['value']) and !empty($data['columns'][0]['search']['value'])) {
				$conditions = [['user_id', '=', $data['columns'][0]['search']['value']]];
			}
			if (isset($data['columns'][5]['search']['value']) and !empty($data['columns'][5]['search']['value'])) {
				$condition1 = [['master_assay_id', '=', $data['columns'][5]['search']['value']]];
			}
			if (isset($data['columns'][4]['search']['value']) and !empty($data['columns'][4]['search']['value'])) {
				$condition2 = [['name', 'like', "%{$data['columns'][4]['search']['value']}%"]];
			}
			$dates = [];
			$daterange = [];
			if (isset($data['columns'][2]['search']['value'])) {
				if (!empty($data['columns'][2]['search']['value'])) {
					$dates = explode(" - ", $data['columns'][2]['search']['value']);
				}
			}
			if (!empty($dates)) {
				$from =  date("Y-m-d", strtotime($dates[0]));
				$to =  date("Y-m-d", strtotime($dates[1]));
				$daterange[0][] = 'date';
				$daterange[0][] = '>=';
				$daterange[0][] = $from;

				$daterange[1][] = 'date';
				$daterange[1][] = '<=';
				$daterange[1][] = $to;
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = ResultMasterAssay::with('result', 'uom', 'master_assay')
				->whereHas('result', function ($result) use ($condition2) {
					$result->whereHas('product', function ($product) use ($condition2) {
						$product->where($condition2);
					});
				})
				->whereHas('result', function ($r) use ($conditions, $daterange) {
					$r->where($conditions);
					$r->where($daterange);
				})
				->where($condition1)
				// ->where($daterange)
				->orderBy($params['orderColumn'], $params['orderDirection'])
				->limit($params['perpage'])
				->offset($params['offset'])
				->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = ResultMasterAssay::with('result', 'uom', 'master_assay')
				->whereHas('result', function ($result) use ($condition2) {
					$result->whereHas('product', function ($product) use ($condition2) {
						$product->where($condition2);
					});
				})
				->whereHas('result', function ($r) use ($conditions, $daterange) {
					$r->where($conditions);
				})
				->where($condition1)
				// ->where($daterange)
				->count();
			$data['offset'] = $params['offset'];
			return response($data, 200, []);
		}
		$data['users'] = User::select('id', 'first_name', 'last_name')->get();
		$data['masterAssay'] = MasterAssay::pluck('name', 'id');
		return view('resultMasterAssay.index', $data);
	}
}
