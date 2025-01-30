<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Theme;

class ThemeController extends BaseController {
	/**
	 * @OA\Get(
	 *     path="/api/themes",
	 *     tags={"Theme"},
	 *     summary="Get all themes",
	 *     description="Get all themes",
	 *     operationId="getThemes",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Themes data",
	 *     )
	 * )
	 */
	public function getThemes() {
		$themes = Theme::get()->toArray();

		$apiMessage = trans('Themes data');

		return parent::api_response($themes, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/themes/{id}",
	 *     tags={"Theme"},
	 *     summary="Get theme by id",
	 *     description="Get theme by id",
	 *     operationId="getThemeById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a theme",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Theme data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getThemeById($id) {
		$themeById = Theme::where('id', $id)->get()->toArray();

		if (empty($themeById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Theme data');

		return parent::api_response($themeById, true, $apiMessage);
	}
}
