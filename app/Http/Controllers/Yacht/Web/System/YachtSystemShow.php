<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtSystemShow
{
    public function __invoke(User $user, Yacht $yacht, YachtSystemNode $yachtSystemNode)
    {
        // Ownership guard
        abort_unless($yacht->user_id === $user->id, 404);

        // Ensure the node belongs to this yacht and is a PARENT
        abort_unless($yachtSystemNode->yacht_id === $yacht->id, 404);
        abort_if(! is_null($yachtSystemNode->parent_id), 404);

        $languageId = 1; // English language

        // Eager-load ONLY what you need on:
        // - the parent itself
        // - its FIRST-LEVEL children (no grandchildren)
        $parent = YachtSystemNode::query()
            ->where('id', $yachtSystemNode->id)
            ->with([
                // parent relations
                'spcNodeType:id,name,description',
                'measures',
                'measures.catalogMeasure',
                'measures.inputUom',
                'spcGroup:id,name,parent_id',
                'spcGroup.parent:id,name',
                'item:id,name,make_id,model_id',
                'item.model:id,name',
                'item.make:id,name,catalog_company_id',
                'item.make.company:id,name',

                // first-level children + minimal details for each child
                'children' => function ($q) use ($yacht) {
                    $q->where('yacht_id', $yacht->id)
                        ->with([
                            'spcNodeType:id,name',
                            'measures',
                            'measures.catalogMeasure',
                            'measures.inputUom',
                            'item:id,name,make_id,model_id',
                            'item.model:id,name',
                            'item.make:id,name',
                        ]);
                    // IMPORTANT: do NOT call ->with('children') here,
                    // so we don't pull grandchildren.
                },
            ])
            ->firstOrFail();

        return view('yacht.system.show', [
            'user'   => $user,
            'yacht'  => $yacht,
            'yachtSystemNode' => $yachtSystemNode,
            'rootNodes'      => collect([$parent]), // <- make it iterable   // single parent node
            // you can access first-level children via $parent->children in Blade
        ]);
    }
}