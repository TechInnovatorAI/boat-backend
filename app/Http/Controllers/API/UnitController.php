<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\CatalogUom;

class UnitController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/units",
     *     tags={"Unit"},
     *     summary="Get all units",
     *     description="Get all units",
     *     operationId="getUnits",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Units data",
     *     )
     * )
     */
    public function getUnits()
    {
        $units = CatalogUom::where('approval_status', 1)->get()->toArray();

        $apiMessage = trans('Units data');

        return parent::api_response($units, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/units/{id}",
     *     tags={"Unit"},
     *     summary="Get unit by id",
     *     description="Get unit by id",
     *     operationId="getUnitById",
     *         security={{"token": {}}},
     * 		 @OA\Parameter(
     *       parameter="id",
     *         name="id",
     *         description="The ID specific to a unit",
     *   		 @OA\Schema(
     *             type="integer"
     *         ),
     *         in="path",
     *         required=false
     *         ),
     *     @OA\Response(
     *       response=200,
     *       description="Unit data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getUnitById($id)
    {
        $unitById = CatalogUom::where('id', $id)->get()->toArray();

        if (empty($unitById)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $apiMessage = trans('Unit data');

        return parent::api_response($unitById, true, $apiMessage);
    }
}
