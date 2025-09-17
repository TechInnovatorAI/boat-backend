<?php

namespace App\Http\Controllers\Yacht\Api;

use App\Models\CatalogMake;
use App\Models\CatalogModel;
use Illuminate\Http\JsonResponse;

class YachtModel
{
    public function __invoke(CatalogMake $make): JsonResponse
    {
        $models = CatalogModel::query()
            ->where('catalog_make_id', $make->id)
            ->orderBy('name')
            ->get(['id','name']);

        return response()->json($models);
    }
}