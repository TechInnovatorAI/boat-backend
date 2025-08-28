<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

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
            'input_value' => 'required|numeric|min:0|max:255',
            'input_uom_id' => [
                'required','integer',
                Rule::exists('catalog_yacht_measure_uoms','catalog_uom_id')
                    ->where('catalog_yacht_measure_id', $request->input('yachtMeasure')),
            ],
        ]);

        $validated['user_id'] = $userId;



        $data = [
            'yacht_id'                 => $yacht->id,
            'catalog_yacht_measure_id' => $validated['yachtMeasure'],
            'value_base'               => $validated['input_value'],   // TODO: convert to base if needed
            'input_value'              => $validated['input_value'],
            'input_uom_id'             => $validated['input_uom_id'] ?? null, // if you capture it
            'source'                   => 'user',
            'measured_at'              => now(),
            ];

        $yacht = YachtMeasure::create($data);

        return redirect()->route('yacht.measure.index', [
            'user' => $user,
            'yacht' => $yacht
        ]);
    }
}