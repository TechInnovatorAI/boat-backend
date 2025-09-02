<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

use App\Models\User;
use App\Models\Yacht;
use App\Models\Measure;
use App\Models\CatalogMeasure;

class YachtMeasureIndex
{
    public function __invoke(User $user, Yacht $yacht)
    {
        $userId = auth()->id();

        $yachtMeasures = Measure::query()
            ->where('measures.sourceable_type', 'Yacht::class' )
            ->where('measures.sourceable_id', $yacht->id)
            ->with([
                'catalogMeasure:id,name,symbol,base_uom_id',
                'catalogMeasure.baseUom:id,symbol',   // base UOM symbol
                'inputUom:id,symbol',                 // input UOM symbol
            ])
            ->orderBy( // sort by related measure name
                CatalogMeasure::select('name')
                ->whereColumn('catalog_measures.id', 'measures.catalog_measure_id')
                ->limit(1)
            )
            ->get([
            'id','catalog_measure_id','value_base','input_value','input_uom_id',
            'sourceable_type','sourceable_id'
            ])
            ->map(fn($m) => [
                'id'             => $m->id,
                'measure_id'     => $m->catalog_measure_id,
                'measure_name'   => $m->catalogMeasure?->name,
                'measure_symbol' => $m->catalogMeasure?->symbol,
                'input_value'    => (float) $m->input_value,
                'input_uom'      => $m->inputUom?->symbol,
                'base_value'     => (float) $m->value_base,
                'base_uom'       => $m->catalogMeasure?->baseUom?->symbol,
            ])
            ->values()
            ->all();

        return view('yacht.measure.index', [
            'yacht' => $yacht,
            'userId' => $userId,
            'yachtMeasures' => $yachtMeasures,
        ]);
    }

}