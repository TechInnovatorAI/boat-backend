<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\SpcGroup;
use App\Models\SpcNode;
use App\Models\SpcText;
use App\Services\Specifications\SpcGroupService;
use App\Services\Specifications\SpecificationTreeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpcNodeChildCreateStore
{
    public function __invoke(SpecificationTreeService $svc, Request $request, SpcGroup $group, SpcNode $node)
    {
        $data = $request->validate([
            // spcNode payload
            'spc_group_id' => 'required|exists:spc_groups,id',
            'spc_node_type_id' => 'required|exists:spc_node_types,id',
            'parent_id' => 'required|exists:spc_nodes,id',
            'catalog_item_id' => 'required|exists:catalog_items,id',
            'sort_order' => 'required|integer|min:1',
            'node' => 'required|string|max:255',
            'can_link' => 'required|boolean',

            // spcText payload
            'language_id' => 'required|exists:languages,id',
            'identifier' => 'required|string|max:255',
            'text' => 'required|string',
            'is_translation' => 'required|boolean',
        ]);

        DB::transaction(function () use ($group, $data) {
            $node = SpcNode::create([
                'spc_group_id' => $data['spc_group_id'],
                'spc_node_type_id' => $data['spc_node_type_id'],
                'parent_id' => $data['parent_id'],
                'catalog_item_id' => $data['catalog_item_id'],
                'node' => $data['node'],
                'sort_order' => $data['sort_order'],
                'can_link' => $data['can_link'],
            ]);

            SpcText::create([
                'spc_node_id' => $node->id,
                'language_id' => $data['language_id'],
                'identifier' => $data['identifier'],
                'text' => $data['text'],
                'is_translation' => $data['is_translation'],
            ]);

        });

        $languageId = 1;
        $groupId = $group->id;
        $structured = $svc->treeForGroup($groupId, $languageId);
        $spcGroup = SpcGroup::findOrFail($groupId);
        $title = $spcGroup->name ?? ('Specification #'.$spcGroup->id);

        return view('admin.specification.nodes.index', [
            'spcGroup'      => $spcGroup,
            'spcGroupTitle' => $title,
            'spcGroupId'    => $groupId,
            'languageId'    => $languageId,
            'structure'     => $structured,
        ])->with('status', 'Child node successfully created');
    }
}