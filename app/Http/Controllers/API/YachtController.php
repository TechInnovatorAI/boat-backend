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
        $companies = CatalogCompany::select('id', 'name')->get();
        $countries = Country::select('id', 'name')->get();

        $yachtMakes = CatalogMake::select('id', 'name')
            ->with(['models' => function ($query) {
                $query->select('id', 'make_id', 'name'); // TO DO > FILTER ON TYPE ID i.e. TYPE 1 = YACHT
            }])->get();

        return response()->json([
            'companies' => $companies,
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
