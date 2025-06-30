<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\CatalogCompany;

class CompanyController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/companies",
     *     tags={"Company"},
     *     summary="Get all companies",
     *     description="Get all companies",
     *     operationId="getCompanies",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Companies data",
     *     )
     * )
     */
    public function getCompanies()
    {
        $companies = CatalogCompany::where('approval_status', 1)->get()->toArray();

        $apiMessage = trans('Companies data');

        return parent::api_response($companies, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/companies/{id}",
     *     tags={"Company"},
     *     summary="Get company by id",
     *     description="Get company by id",
     *     operationId="getCompanyById",
     *         security={{"token": {}}},
     * 		 @OA\Parameter(
     *       parameter="id",
     *         name="id",
     *         description="The ID specific to a company",
     *   		 @OA\Schema(
     *             type="integer"
     *         ),
     *         in="path",
     *         required=false
     *         ),
     *     @OA\Response(
     *       response=200,
     *       description="Company data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getCompanyById($id)
    {
        $companyById = CatalogCompany::where('id', $id)->get()->toArray();

        if (empty($companyById)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $apiMessage = trans('Company data');

        return parent::api_response($companyById, true, $apiMessage);
    }
}
