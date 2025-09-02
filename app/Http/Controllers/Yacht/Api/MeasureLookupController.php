<?php

namespace App\Http\Controllers\Yacht\Api;

use App\Http\Controllers\Controller;
use App\Models\CatalogMeasure;
use App\Models\CatalogUomQuantityKind;
use Illuminate\Http\Request;

class MeasureLookupController extends Controller
{
    // GET /yacht/api/kinds/{kind}/measures
    public function measuresByKind(CatalogUomQuantityKind $kind)
    {
        $measures = CatalogMeasure::query()
            ->join('catalog_uoms as bu', 'bu.id', '=', 'catalog_measures.base_uom_id')
            ->where('bu.uom_quantity_kind_id', $kind->id)
            ->orderBy('catalog_measures.name')
            ->get([
                'catalog_measures.id',
                'catalog_measures.name',
                'catalog_measures.base_uom_id',
            ]);

        return response()->json($measures);
    }

    // GET /yacht/api/measures/{measure}/uoms
    public function uomsForMeasure(CatalogMeasure $measure)
    {
        $uoms = $measure->allowedUoms()
            ->with('kind:id,name')
            ->orderBy('symbol')
            ->get(['catalog_uoms.id','catalog_uoms.name','catalog_uoms.symbol','catalog_uoms.uom_quantity_kind_id']);

        // Optionally ensure base UOM is included first:
        $uoms = $uoms->unique('id')->sortBy(fn($u) => $u->id === $measure->base_uom_id ? 0 : 1)->values();

        return response()->json([
            'base_uom_id' => $measure->base_uom_id,
            'uoms'        => $uoms,
        ]);
    }
}
