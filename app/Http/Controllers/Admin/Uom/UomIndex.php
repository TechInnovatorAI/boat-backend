<?php

namespace App\Http\Controllers\Admin\Uom;

use App\Helpers\DataTableHelper;
use App\Models\CatalogCompany;
use App\Models\CatalogUom;
use App\Models\Country;
use App\Models\Language;
use App\Models\SpcGroup;
use Illuminate\Http\Request;

class UomIndex
{
    public function __invoke(SpcGroup $group)
    {
        $uoms = CatalogUom::with([
            'kind',
            'system',
            'uomMeasures.measure',
            'uomMeasures.measure.modelAssignments.typable',
        ])->orderBy('uom_quantity_kind_id')
            ->orderBy('is_base')
            ->get();

        return view('admin.measure.uom.index', [
            'uoms' => $uoms,
          ]);
    }
}


