<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\CatalogMeasure;
use App\Models\Measure;
use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;
use App\Services\Measures\MeasureConversionService;
use App\Services\Measures\MeasureValueService;
use App\Services\Yacht\cloneSpcNodeToYacht;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class YachtSystemParentCreateStore
{
    public function __invoke(
        Request $request,
        User $user,
        Yacht $yacht,
//        YachtSystemNode $yachtSystemNode,
    ) {

        // Validate + ensure the chosen UoM is allowed for the chosen measure
        $validated = $request->validate([
            'user' => 'required|integer|exists:users,id',
            'parent_id' => 'required|integer|exists:spc_groups,id',
            'child_group_id' => 'required|integer|exists:spc_groups,id',
            'node' => 'required|string|max:255',
            'spc_node_type_id' => 'required|integer|exists:spc_node_types,id',
        ]);


        YachtSystemNode::create([
                'yacht_id'         => $yacht->id,
                'spc_group_id'     => $validated['child_group_id'],
                'spc_node_type_id' => $validated['spc_node_type_id'],
                'parent_id'        => null, // Null for top level system node
                'catalog_item_id'  => null,
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_type' => null,
                'source_id' => null,
                'node' => $validated['node']
        ]);

        return redirect()->route('yacht.system.parents', [
            'user' => $user,
            'yacht' => $yacht
        ])->with('success', 'Saved.');
    }
}