<?php

namespace App\Services\Measures;

use App\Models\CatalogMeasure;
use App\Models\SpcGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MeasureValueService
{
    public function __construct(private MeasureConversionService $converter)
    {
    }

    /**
     * Normalize user input to base units for a given measure.
     *
     * @return array{
     *   catalog_measure_id:int,
     *   input_value:float,
     *   input_uom_id:int,
     *   value_base:float,
     *   decimal_places:int
     * }
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function normalize(int $measureId, float $inputValue, int $inputUomId): array
    {
        /** @var CatalogMeasure $measure */
        $measure = CatalogMeasure::select('id','decimal_places')
            ->findOrFail($measureId);

        // Ensure the UOM is allowed for this measure
        $isAllowed = $measure->allowedUoms()
            ->where('catalog_uoms.id', $inputUomId)
            ->exists();

        if (!$isAllowed) {
            throw ValidationException::withMessages([
                'input_uom_id' => ['Selected UoM is not allowed for this measure.'],
            ]);
        }

        // Convert to base and round to the measure’s precision
        $valueBase = $this->converter->convert($inputValue, $inputUomId);
        $dp = max(0, (int) $measure->decimal_places);
        $valueBase = round($valueBase, $dp);

        return [
            'catalog_measure_id' => $measure->id,
            'input_value'        => $inputValue,
            'input_uom_id'       => $inputUomId,
            'value_base'         => $valueBase,
            'decimal_places'     => $dp,
        ];
    }
}
