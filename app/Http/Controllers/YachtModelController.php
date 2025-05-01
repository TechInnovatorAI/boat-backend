<?php

namespace App\Http\Controllers;

use App\Models\YachtModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class YachtModelController extends Controller
{

    public function index()
    {

        // Find all yacht models
        $yachts = YachtModel::all();

        return view('admin.yacht.index', [
            'yachts' => $yachts
        ]);
    }


    public function getByMake($makeId)
    {
        // Fetch yacht models by make ID
        $models = YachtModel::where('make_id', $makeId)->get(['id', 'model']);

        if ($models->isEmpty()) {
            return response()->json([], 404); // Return an empty array with 404 if no models found
        }

        return response()->json($models);
    }

}