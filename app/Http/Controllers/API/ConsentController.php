<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\ConsentUser;
use App\Models\ConsentText;

class ConsentController extends BaseController {
	/**
	 * @OA\Get(
	 *     path="/api/consent-users",
	 *     tags={"Consent"},
	 *     summary="Get all consent users",
	 *     description="Get all consent users",
	 *     operationId="getConsentUsers",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Consent Users data",
	 *     )
	 * )
	 */
	public function getConsentUsers() {
		$consents = ConsentUser::get()->toArray();

		$apiMessage = trans('Consent Users data');

		return parent::api_response($consents, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/consent-users/{id}",
	 *     tags={"Consent"},
	 *     summary="Get consent user by id",
	 *     description="Get consent user by id",
	 *     operationId="getConsentUserById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a consent user",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Consent User data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getConsentUserById($id) {
		$consentById = ConsentUser::where('id', $id)->get()->toArray();

		if (empty($consentById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Consent User data');

		return parent::api_response($consentById, true, $apiMessage);
	}
}
