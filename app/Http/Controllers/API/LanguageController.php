<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Language;
use App\Models\LanguageText;
use Illuminate\Routing\Controller;

class LanguageController extends Controller {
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
	 *     path="/api/languages",
	 *     tags={"Language"},
	 *     summary="Get all languages",
	 *     description="Get all languages",
	 *     operationId="getLanguages",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Languages data",
	 *     )
	 * )
	 */
	public function getLanguages() {
		$languages = Language::where('status', 1)->get()->toArray();

		$apiMessage = trans('Languages data');

		return $this->api_response($languages, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/languages/{id}",
	 *     tags={"Language"},
	 *     summary="Get language by id",
	 *     description="Get language by id",
	 *     operationId="getLanguageById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a language",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Language data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getLanguageById($id) {
		$languageById = Language::where('id', $id)->get()->toArray();

		if (empty($languageById)) {
			$apiMessage = trans('No data found');

			return $this->api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Language data');

		return $this->api_response($languageById, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/languages-texts",
	 *     tags={"Language"},
	 *     summary="Get all languages texts",
	 *     description="Get all languages texts",
	 *     operationId="getLanguageTexts",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Languages data",
	 *     )
	 * )
	 */
	public function getLanguageTexts() {
		$languageTexts = LanguageText::where('approval_status', 1)->get()->toArray();

		$apiMessage = trans('Language Texts data');

		return $this->api_response($languageTexts, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/languages-texts/{id}",
	 *     tags={"Language"},
	 *     summary="Get language text by id",
	 *     description="Get language text by id",
	 *     operationId="getLanguageTextById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a language text",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Language Text data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getLanguageTextById($id) {
		$languageTextById = LanguageText::where('id', $id)->get()->toArray();

		if (empty($languageTextById)) {
			$apiMessage = trans('No data found');

			return $this->api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Language Text data');

		return $this->api_response($languageTextById, true, $apiMessage);
	}
}
