<?php

namespace App\Http\Controllers\Admin\SpcNodeTypeMeasures;

use App\Models\SpcNodeType;

class ModelMeasureIndex
{
    public function __invoke()
    {

        $measures = SpcNodeType::query()
            ->select(['id','name','description']) // optional: trim columns
            ->with([
                'measureModels:id,typable_id,typable_type,catalog_measure_id', // trim pivot cols
                'measureModels.measure:id,name,description',
                'measureModels.measure.allowedUoms' => fn ($q) =>
                $q->select('catalog_uoms.id','catalog_uoms.name','catalog_uoms.symbol'),
            ])
            ->orderBy('id')
            ->get();

        /*
            $measures = SpcNodeType::with([
                'measureModels',
                'measureModels.measure',
                'measureModels.measure.allowedUoms' => fn ($q) =>
                $q->select('catalog_uoms.id','catalog_uoms.name','catalog_uoms.symbol'),
            ])->get();
*/

        return view('admin.measure.model.index', [
            'measures' => $measures,
          ]);
    }
}


