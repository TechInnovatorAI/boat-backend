<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

use App\Models\CatalogMeasure;
use App\Models\User;
use App\Models\Yacht;
use App\Models\Measure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class YachtMeasureStore
{
    public function __invoke(Request $request, User $user, Yacht $yacht)
    {
        $userId = auth()->id();

        // Validate + ensure the chosen UoM is allowed for the chosen measure
        $validated = $request->validate([
            'yachtMeasure' => 'required|integer|exists:catalog_measure_models,id',
            'input_value' => 'required|numeric|min:0|max:10000',
            'input_uom_id' => [
                'required','integer',
                Rule::exists('catalog_measure_uoms','catalog_uom_id')
                    ->where('catalog_measure_id', $request->input('yachtMeasure')),
            ],
        ]);

        // Load measure (to get base_uom_id & decimal_places)
        /** @var CatalogMeasure $measure */
        $measure = CatalogMeasure::select('id','base_uom_id','decimal_places')
            ->findOrFail($validated['yachtMeasure']);

        $inputValue = (float) $validated['input_value'];
        $inputUomId = (int) $validated['input_uom_id'];

        // Convert to base
        $valueBase = $this->convert($inputValue, $inputUomId);

        // Optional: round to measure’s precision
        $dp = max(0, (int) $measure->decimal_places);
        $valueBase = round($valueBase, $dp);

        // persist
        $measurement = Measure::create([
            'sourceable_type'    => 'Yacht::class',
            'sourceable_id'      => $yacht->id,
            'catalog_measure_id' => $measure->id,
            'value_base'         => $valueBase,
            'input_value'        => $inputValue,
            'input_uom_id'       => $inputUomId,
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

    private function convert(float $value, int $fromUomId): float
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