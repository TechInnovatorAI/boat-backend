<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends BaseController {
	/**
	 * @OA\Get(
	 *     path="/api/brands",
	 *     tags={"Brand"},
	 *     summary="Get all brands",
	 *     description="Get all brands",
	 *     operationId="getBrands",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Brands data",
	 *     )
	 * )
	 */
	public function getBrands() {
		$brands = Brand::where('approval_status', 1)->get()->toArray();

		$apiMessage = trans('Brands data');

		return parent::api_response($brands, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/brand/{id}",
	 *     tags={"Brand"},
	 *     summary="Get brand by id",
	 *     description="Get brand by id",
	 *     operationId="getBrandById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a brand",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Brand data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getBrandById($id) {
		$brandById = Brand::where('id', $id)->get()->toArray();

		if (empty($brandById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Brand data');

		return parent::api_response($brandById, true, $apiMessage);
	}
}
