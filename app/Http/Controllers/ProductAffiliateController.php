<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\ProductAffiliate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\ActionLog;

class ProductAffiliateController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  ProductAffiliate List Page.
	 */
	public function index(Request $request, $id) {
		if ($request->ajax() && isset($request->columns)) {
			$data = $request->all();
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = ProductAffiliate::select('products_affiliates.*', 'affiliates.name as affiliate_name')
			->join('affiliates', 'products_affiliates.affiliate_id', '=', 'affiliates.id')
			->where('product_id', $id)
			->limit($params['perpage'])
			->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = ProductAffiliate::where('product_id', $id)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}
	}

	public function delete($affiliateId, $productId) {
		$affiliate = ProductAffiliate::where([['product_id', $productId],['affiliate_id', $affiliateId]]);
		$affiliate->delete();
	}
}
