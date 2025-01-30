<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionsHistory;
use App\Helpers\DataTableHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SubscriptionsHistoryController extends Controller {

	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  Subscriptions Events List Page.
	 */
	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = [];
			if (isset($data['search']['value']) and !empty($data['search']['value'])) {
				$conditions = [['user_subscription_id', 'like', "%{$data['search']['value']}%"]];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = SubscriptionsHistory::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = SubscriptionsHistory::where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		return view('subscriptionsHistory.index');
	}
}
