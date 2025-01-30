<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\AppVersion;
use Illuminate\Routing\Controller;

class AppVersionController extends Controller {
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
	 *     path="/api/app-versions",
	 *     tags={"AppVersion"},
	 *     summary="Get all versions",
	 *     description="Get all versions",
	 *     operationId="getAppVersions",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="AppVersions data",
	 *     )
	 * )
	 */
	public function getAppVersions() {
		$versions = AppVersion::get()->where('default', 1)->toArray();

		$apiMessage = trans('AppVersions data');

		return $this->api_response($versions, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/app-versions/{id}",
	 *     tags={"AppVersion"},
	 *     summary="Get version by id",
	 *     description="Get version by id",
	 *     operationId="getAppVersionById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a version",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="AppVersion data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getAppVersionById($id) {
		$versionById = AppVersion::where('id', $id)->get()->toArray();

		if (empty($versionById)) {
			$apiMessage = trans('No data found');

			return $this->api_response([], false, $apiMessage);
		}

		$apiMessage = trans('AppVersion data');

		return $this->api_response($versionById, true, $apiMessage);
	}
}
