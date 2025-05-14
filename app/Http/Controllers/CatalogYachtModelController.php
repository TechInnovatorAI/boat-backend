<?php

namespace App\Http\Controllers;

use App\Models\CatalogModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class CatalogYachtModelController extends Controller
{

    public function index()
    {

        // Find all yacht models
        $yachtModels = CatalogModel::with(['type', 'make', 'company'])->get();
//        dd($yachtModels);
        return view('admin.yacht.index', [
            'yachtModels' => $yachtModels
        ]);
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