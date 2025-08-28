<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

use App\Models\CatalogYachtMeasure;
use App\Models\CatalogYachtMeasureUom;
use App\Models\User;
use App\Models\Yacht;

class YachtMeasureCreate
{
    public function __invoke(User $user, Yacht $yacht)
    {
        $catalogYachtMeasures = CatalogYachtMeasure::orderBy('name', 'asc')->get();

        return view('yacht.measure.create', compact(
            'catalogYachtMeasures', 'user', 'yacht'
        ));
    }
}