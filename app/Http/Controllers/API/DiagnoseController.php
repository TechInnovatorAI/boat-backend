<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Diagnose;
use App\Models\DiagnosesIllness;

class DiagnoseController extends BaseController {
	/**
	 * @OA\Get(
	 *     path="/api/diagnoses",
	 *     tags={"Diagnoses"},
	 *     summary="Get all users diagnoses",
	 *     description="Get all users diagnoses",
	 *     operationId="getDiagnoses",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Users diagnoses data",
	 *     )
	 * )
	 */
	public function getDiagnoses() {
		$diagnoses = Diagnose::where('status', 1)->get()->toArray();

		$apiMessage = trans('Users diagnoses data');

		return parent::api_response($diagnoses, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/diagnoses/{id}",
	 *     tags={"Diagnoses"},
	 *     summary="Get user diagnoses by id",
	 *     description="Get user diagnoses by id",
	 *     operationId="getDiagnoseById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a diagnoses",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="User diagnose data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getDiagnoseById($id) {
		$diagnoseById = Diagnose::where('id', $id)->get()->toArray();

		if (empty($diagnoseById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('User diagnose data');

		return parent::api_response($diagnoseById, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/diagnoses-illness",
	 *     tags={"Diagnoses"},
	 *     summary="Get all diagnoses illness",
	 *     description="Get all diagnoses illness",
	 *     operationId="getDiagnosesIllness",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Diagnoses Illness active data",
	 *     )
	 * )
	 */
	public function getDiagnosesIllness() {
		$diagnosesIlness = DiagnosesIllness::where('status', 1)->get()->toArray();

		$apiMessage = trans('Diagnoses Illness active data');

		return parent::api_response($diagnosesIlness, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/diagnoses-illness/{id}",
	 *     tags={"Diagnoses"},
	 *     summary="Get diagnoses illness by id",
	 *     description="Get diagnoses illness by id",
	 *     operationId="getDiagnosesIllnessById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a diagnoses",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Diagnoses Illness data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getDiagnosesIllnessById($id) {
		$diagnosesIllnessById = DiagnosesIllness::where('id', $id)->get()->toArray();

		if (empty($diagnosesIllnessById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Diagnoses Illness data');

		return parent::api_response($diagnosesIllnessById, true, $apiMessage);
	}
}
