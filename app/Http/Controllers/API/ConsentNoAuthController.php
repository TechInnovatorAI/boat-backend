<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\ConsentUser;
use App\Models\ConsentText;
use Illuminate\Routing\Controller;

class ConsentNoAuthController extends Controller {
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
	 *     path="/api/consent-texts",
	 *     tags={"Consent"},
	 *     summary="Get all consent texts",
	 *     description="Get all consent texts",
	 *     operationId="getConsentTexts",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Consent Texts data",
	 *     )
	 * )
	 */
	public function getConsentTexts() {
		$consentTexts = ConsentText::where('is_released', 1)->get()->toArray();

		$apiMessage = trans('Consent Texts data');

		return $this->api_response($consentTexts, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/consent-texts/{id}",
	 *     tags={"Consent"},
	 *     summary="Get consent text by id",
	 *     description="Get consent text by id",
	 *     operationId="getConsentTextById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a consent text",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Consent Text data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getConsentTextById($id) {
		$consentTextById = ConsentText::where('id', $id)->get()->toArray();

		if (empty($consentTextById)) {
			$apiMessage = trans('No data found');

			return $this->api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Consent Text data');

		return $this->api_response($consentTextById, true, $apiMessage);
	}
}
