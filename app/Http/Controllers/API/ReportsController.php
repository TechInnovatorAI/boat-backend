<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\ResultMasterAssay;
use App\Models\MasterAssay;
use App\Models\AssayTemplate;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class ReportsController extends BaseController {
	/**
	 * @OA\Post(
	 *     path="/reports",
	 *     tags={"Reports"},
	 *     summary="Get reports by assay id",
	 *     description="Get reports by assay id",
	 *     operationId="reportsByAssay",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a assay",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Reports filtered by assay",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function reportsByAssay(Request $request) {
		$currentUserId = auth('api')->user()->ID;
		$requestData = $request->all();

		$resultsData = Result::where('user_id', $currentUserId)->get()->toArray();

		$masterAssayArr = [];

		if (empty($requestData['master_assay_id']) || is_null($requestData['master_assay_id'])) {
			$masterAssayArr = MasterAssay::pluck('id');
		} else {
			$masterAssayArr = explode(",", $request->master_assay_id);
		}

		$data = [];
		
		foreach ($masterAssayArr as $masterAssayId) {
			$resultArr = [];

			foreach ($resultsData as $result) {
				if (!isset($requestData['start_date']) || !isset($requestData['end_date'])) {
					// $from = date('Y-m-d', strtotime('-7 days'));
					// $to = date('Y-m-d');
					
					$existingResultMasterAssay = ResultMasterAssay::where([['result_id', $result['id']], ['master_assay_id', $masterAssayId]])
					->with('description', 'uom', 'master_assay', 'resultData')
					->latest()
					->take(7)
					->get()
					->toArray();
				} else {
					$startDate = Carbon::createFromFormat('Y-m-d', $requestData['start_date'])->startOfDay();
					$endDate = Carbon::createFromFormat('Y-m-d', $requestData['end_date'])->endOfDay();

					$existingResultMasterAssay = ResultMasterAssay::where([['result_id', $result['id']], ['master_assay_id', $masterAssayId]])
					->with('description', 'uom', 'master_assay', 'resultData')
					->whereRelation('resultData', function (Builder $query) use($startDate, $endDate) {
						$query->whereBetween('date', [$startDate, $endDate]);
					})
					->latest()
					->get()
					->toArray();
				}

				// 'values.uom',
				$resultsWithValues = parent::getValuesForResultsMasterAssays($existingResultMasterAssay, $result['product_id']);

				if (!empty($resultsWithValues)) {
					$resultArr[] = $resultsWithValues[0];
				}
			}

			
			foreach ($resultArr as $key => $resultItem) {
				$resultValues = $resultItem['values'];

				foreach ($resultValues as $key2 => $resultValue) {
					$assayTemplateMaster = AssayTemplate::where('master_assay_id', $resultItem["master_assay_id"])->with('assayItemTemplates')->get();

					$maxValue = 0;

					foreach ($assayTemplateMaster as $assayTemplateMasterItem) {
						foreach ($assayTemplateMasterItem['assayItemTemplates'] as $assayTemplateMasterItem2) {
							foreach ($assayTemplateMasterItem2['unitValue'] as $assayTemplateMasterItem3) {
								if ($assayTemplateMasterItem3['unit_id'] === $resultValue->unit_id) {
									$tempValue = $assayTemplateMasterItem3['value_graph'] ? number_format((float)($assayTemplateMasterItem3['value_graph'] / 100), 2, '.', '') : 0;

									$maxValue = $tempValue > $maxValue ? $tempValue : $maxValue;
								}
							}
						}
					}
					
					$keyValue = $resultArr[$key]['values'][$key2];

					$keyValue->max_value_graph = $maxValue;
					$keyValue->value_graph = $resultValue->value_graph ? number_format((float)($resultValue->value_graph / 100), 2, '.', '') : "0";
				}
			}

			$reportObj = (object)[];
			$reportObj->assayId = intval($masterAssayId);
			$reportObj->results = $resultArr;

			$data[] = $reportObj;
		}

		$apiMessage = trans('Reports filtered by assay');

		return parent::api_response($data, true, $apiMessage);
	}
}


