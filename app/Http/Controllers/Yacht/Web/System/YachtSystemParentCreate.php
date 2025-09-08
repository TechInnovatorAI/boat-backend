<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\SpcGroup;
use App\Models\SpcNodeType;
use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtSystemParentCreate
{
    public function __invoke(User $user, Yacht $yacht)
    {
        abort_unless($yacht->user_id === $user->id, 404);

        $languageId = 1; // English language

        $spcGroupParents = SpcGroup::all()->where('parent_id', null)->keyBy('id')->toArray();

        $rootNodes = YachtSystemNode::with([
            'measures',
            'measures.catalogMeasure',
            'measures.inputUom',
            'spcNodeType',
            'spcGroup:id,name,parent_id',
            'spcGroup.parent:id,name',
            'item:id,name,make_id,model_id',
            'item.model:id,name',
            'item.make:id,name,catalog_company_id',
            'item.make.company:id,name'
        ])
            ->where('yacht_id', $yacht->id)
            ->whereNull('parent_id')
            ->get();

        $spcNodeTypes = SpcNodeType::all();

        $emptyState = $rootNodes->isEmpty();

        return view('yacht.system.parentCreate', [
            'yacht' => $yacht,
            'user' => $user,
            'node' => $rootNodes,
            'rootNodes' => $rootNodes,
            'emptyState' => $emptyState,
            'spcNodeTypes' => $spcNodeTypes,
            'spcGroupParents' => $spcGroupParents
        ]);
    }
}