<?php

namespace App\Services\Measures;

use App\Models\SpcGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MeasureConversionService
{

    public function convert(float $value, int $fromUomId): float
    {

        // Find conversion to base factor from user_input_uom
        $fromFactor = DB::table('catalog_uoms')
            ->where('id', $fromUomId)
            ->value('to_base_factor');

        if (!$fromFactor) {
            throw ValidationException::withMessages([
                'input_uom_id' => ['No conversion found from selected UoM to the measure’s base unit.'],
            ]);
        }

        return $value * $fromFactor;

    }
}
