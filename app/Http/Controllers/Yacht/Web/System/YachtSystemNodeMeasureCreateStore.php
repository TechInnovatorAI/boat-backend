<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\CatalogMeasure;
use App\Models\Measure;
use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;
use App\Services\Measures\MeasureConversionService;
use App\Services\Measures\MeasureValueService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class YachtSystemNodeMeasureCreateStore
{
    public function __invoke(
        Request $request,
        User $user,
        Yacht $yacht,
        YachtSystemNode $yachtSystemNode,
        MeasureValueService $measureSvc,

//        MeasureConversionService $converter
    ) {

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

        // From measure service class
        $norm = $measureSvc->normalize(
            (int) $validated['yachtMeasure'],
            (float) $validated['input_value'],
            (int) $validated['input_uom_id']
        );

        Measure::create([
                'sourceable_type'    => YachtSystemNode::class,
                'sourceable_id'      => $yachtSystemNode->id,
            ] + $norm);

        return redirect()->route('yacht.system.index', [
            'user' => $user,
            'yacht' => $yacht
        ])->with('success', 'Saved.');
    }
}