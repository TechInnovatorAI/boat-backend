<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\SpcGroup;
use App\Models\SpcNode;
use App\Models\SpcText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpcNodeParentCreateStore
{
    public function __invoke(Request $request, SpcGroup $group)
    {

        $data = $request->validate([
            // spcNode payload
            'can_link' => 'required|boolean',
            'catalog_item_id' => 'required|exists:catalog_items,id',

            // spcText payload
            'language_id' => 'required|exists:languages,id',
            'identifier' => 'required|string|max:255',
            'text' => 'required|string',
            'is_translation' => 'required|boolean',
        ]);

        DB::transaction(function () use ($group, $data) {
            $node = SpcNode::create([
                'spc_group_id' => $group->id,
                'parent_id' => null,
                'sort_order' => 0,
                'can_link' => $data['can_link'],
                'catalog_item_id' => $data['catalog_item_id'],
            ]);

        SpcText::create([
                'spc_node_id' => $node->id,
                'language_id' => $data['language_id'],
                'identifier' => $data['identifier'],
                'text' => $data['text'],
                'is_translation' => $data['is_translation'],
            ]);

        });

        return redirect()->route('specification.nodes.index', ['group' => $group->id])
            ->with('status', 'Specification Parent Node successfully created.');
    }
}


