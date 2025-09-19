<?php

namespace App\Http\Controllers\Ajax;

use App\Models\CatalogMeasure;
use App\Models\SpcGroup;

class SpcGroupChildIndex
{
    public function __invoke(SpcGroup $spcGroup)
    {
//        $rows = $measure->allowedUoms()

        $rows = $spcGroup->children()
            ->select('id','name')
            ->withCount('children')
            ->orderBy('name')
            ->get();

        return response()->json($rows);
    }
}