<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\CatalogMeasure;
use App\Models\CatalogMeasureModel;
use App\Models\Measure;
use App\Models\SpcNodeType;
use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtSystemNodeMeasureCreate
{
    public function __invoke(User $user, Yacht $yacht, YachtSystemNode $yachtSystemNode)
    {

        $yachtSystemNode->loadMissing('spcNodeType');
        $spcNodeType = $yachtSystemNode->spcNodeType;

        // Measures already recorded for this yacht
        $existingMeasureIds = Measure::query()
            ->where('sourceable_type', $yachtSystemNode->getMorphClass())
            ->where('sourceable_id', $yachtSystemNode->id)
            ->pluck('catalog_measure_id');

        $yachtMeasures = CatalogMeasureModel::query()
            ->whereMorphedTo('typable', $spcNodeType)
            // allow rows defined for this specific object OR generic rows for the type
            ->where(function ($q) use ($spcNodeType) {
                $q->whereNull('typable_id')
                    ->orWhere('typable_id', $spcNodeType->getKey());
            })
            ->whereNotIn('catalog_measure_id', $existingMeasureIds)
            ->with(['measure:id,name,symbol',])
            ->orderBy(
                CatalogMeasure::select('name')
                    ->whereColumn('catalog_measures.id', 'catalog_measure_models.catalog_measure_id')
                    ->limit(1)
            )
            ->get([
                'id',
                'catalog_measure_id',
                'typable_type',
                'typable_id',
            ]);
        $type = $yachtSystemNode->spcNodeType;

        return view('yacht.system.measure.create',[
            'user' => $user,
            'yacht' => $yacht,
            'node' => $yachtSystemNode,
            'yachtMeasures' => $yachtMeasures,
            'type' => $type,
        ]);
    }
}