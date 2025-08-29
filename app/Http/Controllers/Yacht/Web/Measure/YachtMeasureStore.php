<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

use App\Models\CatalogYachtMeasure;
use App\Models\User;
use App\Models\Yacht;
use App\Models\YachtMeasure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class YachtMeasureStore
{
    public function __invoke(Request $request, User $user, Yacht $yacht)
    {
        $userId = auth()->id();

        // Validate + ensure the chosen UoM is allowed for the chosen measure
        $validated = $request->validate([
            'yachtMeasure' => 'required|integer|exists:catalog_yacht_measures,id',
            'input_value' => 'required|numeric|min:0|max:10000',
            'input_uom_id' => [
                'required','integer',
                Rule::exists('catalog_yacht_measure_uoms','catalog_uom_id')
                    ->where('catalog_yacht_measure_id', $request->input('yachtMeasure')),
            ],
        ]);

        //$validated['user_id'] = $userId;

        // Load measure (to get base_uom_id & decimal_places)
        /** @var CatalogYachtMeasure $measure */
        $measure = CatalogYachtMeasure::select('id','base_uom_id','decimal_places')
            ->findOrFail($validated['yachtMeasure']);

        $inputValue = (float) $validated['input_value'];
        $inputUomId = (int) $validated['input_uom_id'];
        $baseUomId  = (int) $measure->base_uom_id;

        // Convert to base
        if ($inputUomId === $baseUomId) {
            $valueBase = $inputValue;
        } else {
            $valueBase = $this->convert($inputValue, $inputUomId, $baseUomId);
        }

        // Optional: round to measure’s precision
        $dp = max(0, (int) $measure->decimal_places);
        $valueBase = round($valueBase, $dp);

        // persist
        $measurement = YachtMeasure::create([
            'yacht_id'                 => $yacht->id,
            'catalog_yacht_measure_id' => $measure->id,
            'value_base'               => $valueBase,
            'input_value'              => $inputValue,
            'input_uom_id'             => $inputUomId,
            'source'                   => 'user',
            'measured_at'              => now(),
            ]);

        return redirect()->route('yacht.measure.index', [
            'user' => $user,
            'yacht' => $yacht
        ])->with('success', 'Saved.');
    }

    /**
     * Convert a value from one UoM to another using `units_conversion`.
     * Expects rows like: from_uom_id, to_uom_id, factor, offset (offset default 0).
     */
    private function convert(float $value, int $fromUomId, int $toUomId): float
    {
        // Direct
        $row = DB::table('units_conversion')
            ->where('from_uom_id', $fromUomId)
            ->where('to_uom_id', $toUomId)
            ->first();

        if ($row) {
            $factor = (float) ($row->factor ?? 1.0);
            $offset = (float) ($row->offset ?? 0.0);
            // y = x * factor + offset
            return $value * $factor + $offset;
        }

        // Reverse (invert)
        $rev = DB::table('units_conversion')
            ->where('from_uom_id', $toUomId)
            ->where('to_uom_id', $fromUomId)
            ->first();

        if ($rev) {
            $factor = (float) ($rev->factor ?? 1.0);
            $offset = (float) ($rev->offset ?? 0.0);
            // Reverse of y = x*factor + offset  =>  x = (y - offset)/factor
            return ($value - $offset) / max($factor, 1e-12);
        }

        // No mapping found
        throw ValidationException::withMessages([
            'input_uom_id' => ['No conversion found from selected UoM to the measure’s base unit.'],
        ]);
    }
}