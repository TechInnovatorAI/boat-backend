<?php

namespace App\Http\Controllers\Ajax;

use App\Models\CatalogMeasure;

class MeasureUomsIndex
{
    public function __invoke(CatalogMeasure $measure)
    {
        $rows = $measure->allowedUoms()
            ->select('catalog_uoms.id as id', 'catalog_uoms.symbol', 'catalog_uoms.description')
            ->orderBy('catalog_uoms.symbol')
            ->get();

        return response()->json($rows);
    }
}