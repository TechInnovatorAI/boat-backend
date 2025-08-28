<?php

namespace App\Http\Controllers\Ajax;

use App\Models\CatalogYachtMeasure;

class MeasureUomsIndex
{
    public function __invoke(CatalogYachtMeasure $measure)
    {
        return $measure->allowedUoms()
            ->select('catalog_uoms.id as id', 'catalog_uoms.symbol', 'catalog_uoms.description')
            ->orderBy('catalog_uoms.symbol')
            ->get();
    }
}