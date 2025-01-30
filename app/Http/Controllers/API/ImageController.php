<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Image;
use Illuminate\Support\Facades\Validator;

class ImageController extends BaseController {
	/**
	 * @OA\Get(
	 *     path="/api/images",
	 *     tags={"Image"},
	 *     summary="Get all images",
	 *     description="Get all images",
	 *     operationId="getImages",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Images data",
	 *     )
	 * )
	 */
	public function getImages() {
		$images = Image::get()->toArray();

		$apiMessage = trans('Images data');

		return parent::api_response($images, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/images/{id}",
	 *     tags={"Image"},
	 *     summary="Get image by id",
	 *     description="Get image by id",
	 *     operationId="getImageById",
	 * 		 security={{"token": {}}},
	 * 		 @OA\Parameter(
	 *   	   parameter="id",
	 *   		 name="id",
	 *   		 description="The ID specific to a image",
	 *   		 @OA\Schema(
	 *     		 type="integer"
	 *   		 ),
	 *   		 in="path",
	 *   		 required=false
	 * 		 ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Image data",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="No data found",
	 *     )
	 * )
	 */
	public function getImageById($id) {
		$imageById = Image::where('id', $id)->get()->toArray();

		if (empty($imageById)) {
			$apiMessage = trans('No data found');

			return parent::api_response([], false, $apiMessage);
		}

		$apiMessage = trans('Image data');

		return parent::api_response($imageById, true, $apiMessage);
	}

	public function imageStore(Request $request) {
		$input = $request->all();
		$validator = Validator::make($input, [
			'type' => 'required',
			'image' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
		]);

		if ($validator->fails()) {
			return $this->api_response([], false, $validator->errors()->first(), 422);
		}

		$imagesDir = $request->type === 'profile' ? 'public/images/profile' : 'public/images/results';
		$image_path = $request->file('image')->store($imagesDir);
		$imagePieces = explode("/", $image_path);

		$data = Image::create([
			'name' => $imagePieces[3],
			'description' => $request->type,
			'url' => 'storage/' . $imagePieces[1] . '/' . $imagePieces[2] . '/' . $imagePieces[3]
		]);

		$apiMessage = trans('Image created!');

		return parent::api_response($data, true, $apiMessage);
	}
}
