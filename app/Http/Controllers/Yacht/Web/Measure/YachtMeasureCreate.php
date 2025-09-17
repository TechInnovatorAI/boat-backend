<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

use App\Models\User;
use App\Models\Yacht;
use App\Models\Measure;
use App\Models\CatalogMeasure;
use App\Models\CatalogMeasureModel;



class YachtMeasureCreate
{
    public function __invoke(User $user, Yacht $yacht)
    {
        $modelType = yacht::class;

        // Measures already recorded for this yacht
        $existingMeasureIds = Measure::query()
            ->where('sourceable_type', 'Yacht::class')
            ->where('sourceable_id', $yacht->id)
            ->pluck('catalog_measure_id');

        $yachtMeasures = CatalogMeasureModel::query()
            ->where('typable_type', $modelType)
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
            ]);

        return view('yacht.measure.create',[
            'user' => $user,
            'yacht' => $yacht,
            'yachtMeasures' => $yachtMeasures,
        ]);
    }
}