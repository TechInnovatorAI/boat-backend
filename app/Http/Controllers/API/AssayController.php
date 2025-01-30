<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\AssayTemplate;
use App\Models\MasterAssay;
use App\Models\AssayItemTemplate;

class AssayController extends BaseController {
	/**
	 * @OA\Get(
	 *     path="/api/master-assays",
	 *     tags={"Master Assays"},
	 *     summary="Get all master assays",
	 *     description="Get all master assays",
	 *     operationId="getMasterAssays",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Master Assays data",
	 *     )
	 * )
	 */
	public function getMasterAssays() {
		$masterAssays = MasterAssay::where('approval_status', 1)->orderBy('name', 'asc')->get()->toArray();

		$apiMessage = trans('Master Assays data');

		return parent::api_response($masterAssays, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/master-assays/{id}",
	 *     tags={"Master Assays"},
	 *     summary="Get master assay by id",
	 *     description="Get master assay by id",
	 *     operationId="getMasterAssayById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a master assay",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Master Assay data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getMasterAssayById($id) {
		$masterAssayById = MasterAssay::where('id', $id)->get()->toArray();

		if (empty($masterAssayById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Master Assay data');

		return parent::api_response($masterAssayById, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/assay-templates",
	 *     tags={"Assay Templates"},
	 *     summary="Get all assay templates",
	 *     description="Get all assay templates",
	 *     operationId="getAssayTemplates",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Assay Templates data",
	 *     )
	 * )
	 */
	public function getAssayTemplates() {
		$assayTemplates = AssayTemplate::get()->toArray();

		$apiMessage = trans('Assay Templates data');

		return parent::api_response($assayTemplates, true, $apiMessage);
	}

		/**
	 * @OA\Get(
	 *     path="/api/assay-templates/{id}",
	 *     tags={"Assay Templates"},
	 *     summary="Get assay template by id",
	 *     description="Get assay template by id",
	 *     operationId="getAssayTemplateById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a assay template",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Assay Template data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getAssayTemplateById($id) {
		$assayTemplateById = AssayTemplate::where('id', $id)->get()->toArray();

		if (empty($assayTemplateById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Assay Template data');

		return parent::api_response($assayTemplateById, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/assay-item-templates",
	 *     tags={"Assay Templates"},
	 *     summary="Get all assay item templates",
	 *     description="Get all assay item templates",
	 *     operationId="getAssayItemTemplates",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Assay Item Templates data",
	 *     )
	 * )
	 */
	public function getAssayItemTemplates() {
		$assayItemTemplates = AssayItemTemplate::get()->toArray();

		$apiMessage = trans('Assay Item Templates data');

		return parent::api_response($assayItemTemplates, true, $apiMessage);
	}

	
		/**
	 * @OA\Get(
	 *     path="/api/assay-item-templates/{id}",
	 *     tags={"Assay Templates"},
	 *     summary="Get assay item template by id",
	 *     description="Get assay item template by id",
	 *     operationId="getAssayItemTemplateById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a assay template",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Assay Item Template data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getAssayItemTemplateById($id) {
		$assayItemTemplateById = AssayItemTemplate::where('id', $id)->get()->toArray();

		if (empty($assayItemTemplateById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Assay Item Template data');

		return parent::api_response($assayItemTemplateById, true, $apiMessage);
	}
}
