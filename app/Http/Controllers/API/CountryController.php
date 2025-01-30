<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\Country;

class CountryController extends Controller {
	public function api_response($data, $success = true, $message = null, $status = 200, $type = null) {
    if (is_object($data)) {
      $data = $data->toArray();
    } else if (empty($data)) {
      $data = (object)$data;
    }

    $payload = [
      'status' => $success,
      'message' => $message,
      'data' => $data,
      'type' => $type
    ];

    return response()->json($payload, $status);
  }

	/**
	 * @OA\Get(
	 *     path="/api/countries",
	 *     tags={"Country"},
	 *     summary="Get all countries",
	 *     description="Get all countries",
	 *     operationId="getCountries",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Countries data",
	 *     )
	 * )
	 */
	public function getCountries() {
		$countries = Country::get()->toArray();

		$apiMessage = trans('Countries data');

		return $this->api_response($countries, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/countries/{id}",
	 *     tags={"Country"},
	 *     summary="Get country by id",
	 *     description="Get country by id",
	 *     operationId="getCountryById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a country",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Country data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getCountryById($id) {
		$countryById = Country::where('id', $id)->get()->toArray();

		if (empty($countryById)) {
			$apiMessage = trans('No data found');

			return $this->api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Country data');

		return $this->api_response($countryById, true, $apiMessage);
	}
}
