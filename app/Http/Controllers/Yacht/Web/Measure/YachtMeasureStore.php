<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

use App\Models\User;
use App\Models\Yacht;
use App\Models\Measure;
use App\Services\Measures\MeasureValueService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class YachtMeasureStore
{
    public function __invoke(
        Request $request,
        User $user,
        Yacht $yacht,
        MeasureValueService $measureSvc)
    {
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

        // Use service class
        $norm = $measureSvc->normalize(
            (int) $validated['yachtMeasure'],
            (float) $validated['input_value'],
            (int) $validated['input_uom_id']
        );

        Measure::create([
                'sourceable_type' => Yacht::class,
                'sourceable_id'   => $yacht->id,
            ] + $norm);

        return redirect()->route('yacht.measure.index', [
            'user' => $user,
            'yacht' => $yacht
        ])->with('success', 'Saved.');
    }
}