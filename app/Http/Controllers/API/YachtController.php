<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\Country;
use App\Models\Yacht;
use Illuminate\Http\Request;
use App\Models\CatalogUom;

class YachtController extends BaseController
{


    public function create()
    {

        // to do - limit companies to yacht models / multilanguage country names / add country iso codes
        // user users-session-language
        
        /*$companies = CatalogCompany::whereHas('yachtModels', function ($query) {
            $query->where('catalog_type_id', 1);
        })
            ->select('id', 'name')
            ->get()
            ->map(function ($company) {
                return [
                    'id' => $company->id,
                    'name' => $company->name,
                ];
            });*/

        $companies2 = CatalogCompany::select('id', 'name')->get()->map(function ($company) {
            return [
                'id' => $company->id,
                'name' => $company->name,
            ];
        });


        $countries = Country::select('id', 'name')->get()->map(function ($country) {
            return [
                'id' => $country->id,
                'name' => $country->name,
            ];
        });

        $yachtMakes = CatalogMake::select('id', 'name')
            ->with(['models' => function ($query) {
                $query->select('id', 'make_id', 'name', 'catalog_type_id')
                    ->where('catalog_type_id', '=', 1); // 1 = Yacht
            }])->get()
            ->map(function ($make) {
                return [
                    'id' => $make->id,
                    'name' => $make->name,
                    'models' => $make->models->map(function ($model) {
                        return [
                            'id' => $model->id,
                            'name' => $model->name,
                            'make_id' => $model->make_id,
                        ];
                    })->values(),
                ];
            });

        return response()->json([
            //'companies' => $companies,
            'companies1' => $companies2,
            'countries' => $countries,
            'yacht_makes' => $yachtMakes,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/yachts",
     *     tags={"Yachts"},
     *     summary="Create yacht",
     *     description="Create yacht",
     *     operationId="",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Yacht data",
     *     )
     * )
     */
    public function store(Request $request)
    {
        $userId = auth()->id(); // or auth('sanctum')->id() if using Sanctum

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'build_date' => 'required|date',
            'country_id' => 'required|integer|exists:countries,id',
            'catalog_model_id' => 'required|integer|exists:catalog_models,id',
        ]);

        $validated['user_id'] = $userId;

        $yacht = Yacht::create($validated);

        return response()->json([
            'message' => 'Yacht created successfully.',
            'yacht' => $yacht
        ], 201); // 201 = Created
    }


}
