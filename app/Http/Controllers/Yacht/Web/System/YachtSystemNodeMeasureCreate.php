<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\CatalogMeasure;
use App\Models\CatalogMeasureModel;
use App\Models\Measure;
use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtSystemNodeMeasureCreate
{
    public function __invoke(User $user, Yacht $yacht, YachtSystemNode $node )
    {
        $modelType = 'YachtSystemNode';

        // Measures already recorded for this yacht
        $existingMeasureIds = Measure::query()
            ->where('sourceable_type', 'YachtSystemNode::class')
            ->where('sourceable_id', $node->id)
            ->pluck('catalog_measure_id');

        $yachtMeasures = CatalogMeasureModel::query()
            ->where('model_type', $modelType)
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
                'model_type',
            ]);

        return view('yacht.system.measure.create',[
            'user' => $user,
            'yacht' => $yacht,
            'node' => $node,
            'yachtMeasures' => $yachtMeasures,
        ]);
    }
}