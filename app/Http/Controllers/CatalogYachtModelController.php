<?php

namespace App\Http\Controllers;

use App\Models\SpcNodeType;
use App\Models\CatalogModel;
use App\Models\CatalogType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class CatalogYachtModelController extends Controller
{

    public function index()
    {
 /*       // Find all yacht models
        $yachtTypeId = SpcNodeType::where('name', 'yacht')->value('id');

        dd(CatalogModel::with(['make.company'])->get());

        $yachtModelsAll = CatalogModel::with(['make.company'])
            ->where('spc_node_type_id', $yachtTypeId)
            ->join('catalog_makes', 'catalog_make.id', '=', 'catalog_models.make_id')
            ->select('catalog_models.*')
            ->orderBy('catalog_makes.name')
            ->orderBy('catalog_models.name')
            ->get();



/*        $yachtModelsAll = CatalogModel::with(['make.company'])
            ->where('spc_node_type_id', $yachtTypeId)
            ->orderByRelation('make.name')   // Laravel 9+: orders by related column
            ->orderBy('name')
            ->get();



        $yachtModelsAll = SpcNodeType::with([
            'catalogType',
            'catalogModel',
            'catalogMake.company'
        ])->whereHas('catalogType', function ($query) {
            $query->where('name', 'yacht');
        })->get();

        $yachtModelsData = $yachtModelsAll->map(function ($item) {
            return [
                'id' => $item->id,
                'shortName' => $item->name,
                'type' => optional($item->catalogType)->name,
                'name' => $item->name,
                'make' => optional($item->catalogMake)->name,
                'model' => optional($item->catalogModel)->name,
                'company' => optional($item->catalogMake->company)->name,
            ];
        });

        $yachtModels = json_decode(json_encode($yachtModelsData));

        return view('admin.yacht.index', [
            'yachtModels' => $yachtModels
        ]);
 */
    }

    public function show($id)
    {
        $yachtModel = CatalogModel::with(['type', 'make', 'company'])
            ->where('make_id', $id)
            ->first(['id', 'name', 'type_id', 'make_id', 'company_id']);

        return view('admin.yacht.show', [
            'yachtModel' => $yachtModel
        ]);
    }

    public function getByMake($makeId)
    {
        // Fetch yacht models by make ID
        $models = CatalogModel::where('make_id', $makeId)->get(['id', 'name']);

        if ($models->isEmpty()) {
            return response()->json([], 404); // Return an empty array with 404 if no models found
        }

        return response()->json($models);
    }

}