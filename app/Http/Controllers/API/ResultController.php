<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use App\Models\MasterAssay;
use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\ResultImage;
use App\Models\ResultMasterAssay;
use App\Models\AssayTemplate;
use App\Models\AssayTemplateUnit;
use App\Models\AssayItemTemplate;
use App\Models\AssayItemTemplateUnit;
use Illuminate\Support\Facades\Validator;

class ResultController extends BaseController {
	/**
	 * @OA\Get(
	 *     path="/api/results",
	 *     tags={"Result"},
	 *     summary="Get all results",
	 *     description="Get all results",
	 *     operationId="getResults",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Results data",
	 *     )
	 * )
	 */
	public function getResults() {
		$currentUserId = auth('api')->user()->ID;

		$results = Result::where('user_id', $currentUserId)->with('product')->get()->toArray();

		$apiMessage = trans('Results data');

		return parent::api_response($results, true, $apiMessage);
	}

	/**
	 * @OA\Post(
	 *     path="/resultsByAssay",
	 *     tags={"Result"},
	 *     summary="Get result by assay id",
	 *     description="Get result by assay id",
	 *     operationId="getResultsByAssay",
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
	 *       description="Results data filtered by assay",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getResultsByAssay(Request $request) {
		$currentUserId = auth('api')->user()->ID;

		$data = $request->all();

		if (empty($data['master_assay_id']) || is_null($data['master_assay_id'])) {
			$apiMessage = trans('All results data with no assay');

			if (!isset($data['skip']) || !isset($data['limit'])) {
				$results = Result::where('user_id', $currentUserId)
				->orderBy('date', 'desc')
				->with('product', 'resultMasterAssays.master_assay', 'resultMasterAssays.description')
				->get()
				->toArray();
			} else {
				$results = Result::where('user_id', $currentUserId)
				->orderBy('date', 'desc')
				->with('product', 'resultMasterAssays.master_assay', 'resultMasterAssays.description')
				->skip($data['skip'])
				->take($data['limit'])
				->get()
				->toArray();

				$resultsCount = Result::where('user_id', $currentUserId)
				->orderBy('date', 'desc')
				->count();

				$resultsSum = $resultsCount - ($data['skip'] + $data['limit']);
				$remaining = $resultsSum > 0 ? $resultsSum : 0;
				$apiMessage = trans('Results data with no assay. Skip: ' . $data['skip'] . '. Limit: ' . $data['limit'] . '. Remaining: ' . $remaining);
			}

			$resultsWithValues = parent::getValuesForResults($results);


			return parent::api_response($resultsWithValues, true, $apiMessage);
		}

		$apiMessage = trans('All results data filtered by assay');

		$explode = explode(",", $data['master_assay_id']);
		$assayArr = [];

		foreach ($explode as $explodeItem) {
			$assayData = MasterAssay::find($explodeItem);

			if (!empty($assayData)) {
				$resultMasterAssayArr = ResultMasterAssay::where('master_assay_id', $explodeItem)->select('result_id')->get()->toArray();

				$newArr = [];

				foreach ($resultMasterAssayArr as $assayItem) {
					$newArr[] = $assayItem["result_id"];
				}

				if (!isset($data['skip']) || !isset($data['limit'])) {
					$results = Result::whereIn('id', $newArr)
					->where('user_id', $currentUserId)
					->orderBy('date', 'desc')
					->with('product', 'resultMasterAssays.uom', 'resultMasterAssays.master_assay', 'resultMasterAssays.description')
					->get()
					->toArray();
				} else {
					$results = Result::whereIn('id', $newArr)
					->where('user_id', $currentUserId)
					->orderBy('date', 'desc')
					->with('product', 'resultMasterAssays.uom', 'resultMasterAssays.master_assay', 'resultMasterAssays.description')
					->skip($data['skip'])
					->take($data['limit'])
					->get()
					->toArray();

					$resultsCount = Result::whereIn('id', $newArr)
					->where('user_id', $currentUserId)
					->orderBy('date', 'desc')
					->count();
	
					$resultsSum = $resultsCount - ($data['skip'] + $data['limit']);
					$remaining = $resultsSum > 0 ? $resultsSum : 0;

					$apiMessage = trans('Results data filtered by assay. Skip: ' . $data['skip'] . '. Limit: ' . $data['limit'] . '. Remaining: ' . $remaining);
				}

				$resultsWithValues = parent::getValuesForResults($results);

				if (count($resultsWithValues) > 0) {
					$assayArr = array_merge($assayArr, $resultsWithValues);
				}
			}
		}


		return parent::api_response($assayArr, true, $apiMessage);
	}

	/**
   * @OA\Post(
   *     path="/api/results",
   *     tags={"Result"},
   *     summary="Create result",
   *     description="Create result",
   *     operationId="createResult",
   * 		 security={{"token": {}}},
   * 	   @OA\RequestBody(
   *       description="Input data format",
   *       @OA\MediaType(
   *         mediaType="application/x-www-form-urlencoded",
   *         @OA\Schema(
   *           type="object",
	 * 					 required={"product_id", "date", "master_assay_data"},
   *           @OA\Property(
   *             property="product_id",
   *             description="Product id",
   *             type="product_id",
   *           ),
   *           @OA\Property(
   *             property="date",
   *             description="Date",
   *             type="date",
   *           ),
	 *           @OA\Property(
   *             property="master_assay_data",
   *             description="Master assay data",
   *             type="master_assay_data",
   *           )
   *         )
   *       )
   *     ),
   *     @OA\Response(
   *       response=200,
   *       description="Result added successfully!",
   *     ),
   *     @OA\Response(
   *       response=400,
   *       description="Wrong data sent to server."
   *     ),
   * )
   */
	public function createResult(Request $request) {
		$currentUserId = auth('api')->user()->ID;

		$data = $request->all();
		$validator = Validator::make($data, [
			'product_id' => 'required',
			'date' => 'required',
			'master_assay_data' => 'required',
		]);

		if ($validator->fails()) {
      return $this->api_response([], false, $validator->errors(), 422, 'entityMissing');
		}

		$json_decode = json_decode($data['master_assay_data'], true);
		$resultAssayList = $json_decode['result_master_assay'];

		$assayTemplates = AssayTemplate::where('product_id', $data['product_id'])->get();

		if (count($resultAssayList) !== count($assayTemplates)) {
			$apiMessage = trans('Please fill all right product assays.');

			return parent::api_response([], false, $apiMessage);
		}

		$result = new Result();
		$result->user_id = $currentUserId;
		$result->product_id = $data['product_id'];
		$result->date = $data['date'];
		$updatedResult = $result->save();

		if ($request->images) {
			$resultImages = explode(",", $request->images);

			foreach ($resultImages as $resultImage) {
				$image = new ResultImage();
				$image->result_id = $result->id;
				$image->image_id = $resultImage;
				$image->save();
			}
		}

		foreach ($resultAssayList as $assayData) {
			$assayValidator = Validator::make($assayData, [
				'master_assay_id' => 'required',
				'assay_label' => 'required',
				'column_position' => 'required',
				'description_id' => 'required',
				'uom_id' => 'required',
				'value' => 'required',
				'text_color' => 'required',
				'background_color' => 'required',
			]);

			if ($assayValidator->fails()) {
				return $this->api_response([], false, $assayValidator->errors(), 422, 'entityMissing');
			}

			$assay = new ResultMasterAssay();
			$assay->result_id = $result['id'];
			$assay->master_assay_id = $assayData['master_assay_id'];
			$assay->assay_label = $assayData['assay_label'];
			$assay->column_position = $assayData['column_position'];
			$assay->description_id = $assayData['description_id'];
			$assay->uom_id = $assayData['uom_id'];
			$assay->value = $assayData['value'];
			$assay->text_color = $assayData['text_color'];
			$assay->background_color = $assayData['background_color'];
			$assay->background_color_second = isset($assayData['background_color_second']) ? $assayData['background_color_second'] : null;
			$assay->background_color_third = isset($assayData['background_color_third']) ? $assayData['background_color_third'] : null;

			$assay->save();

			$assayTemplate =  AssayTemplate::where([['product_id', $data['product_id']], ['master_assay_id', $assayData['master_assay_id']]])->first();

			if (is_null($assayTemplate)) {
				$apiMessage = trans('Wrong data sent to server.');

				return parent::api_response([], false, $apiMessage);
			}

			$arrAssayItemTemplate = AssayItemTemplate::where([['assay_template_id', $assayTemplate->id], ['positionNo', $assayData['column_position']]])->first();
			
			if (is_null($arrAssayItemTemplate)) {
				$apiMessage = trans('Wrong data sent to server.');

				return parent::api_response([], false, $apiMessage);
			}

			$arrAssayItemTemplateUnit = AssayItemTemplateUnit::where('assay_item_template_id', $arrAssayItemTemplate->id)->get();

			if (is_null($arrAssayItemTemplateUnit)) {
				$apiMessage = trans('Wrong data sent to server.');

				return parent::api_response([], false, $apiMessage);
			}
		}

		if ($updatedResult) {
			$apiMessage = trans('Result added successfully!');

			return parent::api_response($result, true, $apiMessage);
		}
	}

	/**
	 * @OA\Get(
	 *     path="/api/results/{id}",
	 *     tags={"Result"},
	 *     summary="Get result by id",
	 *     description="Get result by id",
	 *     operationId="getResultById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a result",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Result data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getResultById($id) {
		$currentUserId = auth('api')->user()->ID;

		$resultById = Result::where([['id', $id], ['user_id', $currentUserId]])->with('resultMasterAssays.uom', 'resultMasterAssays.master_assay', 'product', 'resultImages', 'resultMasterAssays.description')->get()->toArray();

		$resultsWithValues = parent::getValuesForResults($resultById);

		if (empty($resultsWithValues)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Result data');

		return parent::api_response($resultsWithValues, true, $apiMessage);
	}
}
