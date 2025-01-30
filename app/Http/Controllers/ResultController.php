<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\User;
use App\Models\Result;
use App\Models\ResultMasterAssay;
use App\Models\ResultImage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ResultController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  Result List Page.
	 */
	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = [];
			if (isset($data['search']['value']) and !empty($data['search']['value'])) {
				$conditions = [['name', 'like', "%{$data['search']['value']}%"]];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = Result::with('user.get_country', 'product.brand.company')->where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = Result::with('user.get_country', 'product.brand.company')->where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		return view('result.index');
	}

	public function view(Request $request, $id) {
		$data['currentResultData'] = Result::with('user.get_country', 'product.brand.company')->where('id', $id)->get()->first();
		$data['results'] = ResultMasterAssay::with('result', 'uom', 'master_assay')->where('result_id', $id)->get();
		$data['images'] = ResultImage::with('image')->where('result_id', $id)->get();

		// $masterProductId = $data['product']['master_product_id'];
		// $masterProductData = MasterProduct::find($masterProductId);

		// $data['allProducts'] = Product::with('brand')->get();
		// $data['brands'] = Brand::pluck('name', 'id');
		// $data['product_categories'] = ProductCategory::pluck('name', 'id');
		// $data['currentProductVersion'] = $masterProductData->current_version_id;
		// $data['productVersions'] = Product::where('master_product_id', $masterProductData->id)->get();
		// $data['productVersionsLast'] = Product::where('master_product_id', $masterProductData->id)->get('version')->last();
		// $data['master_assays'] = MasterAssay::pluck('name', 'id');
		// $data['units'] = Unit::pluck('name', 'id');
		// $massays = AssayTemplate::with('assayItemTemplates')->where('product_id', $id)->get();

		// $count = [];
		// foreach ($massays as $key => $massay) {
		// 	$count[] = count($massay->assayItemTemplates);
		// }
		// $data['count'] = !empty($count) ? max($count) : 0;
		return view('result.view', $data);
	}
}
