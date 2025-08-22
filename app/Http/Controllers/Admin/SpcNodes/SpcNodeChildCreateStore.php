<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Models\ReqText;
use App\Services\Requirements\SpcGroupService;
use App\Services\Requirements\SpecificationTreeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpcNodeChildCreateStore
{
    public function __invoke(SpecificationTreeService $svc, Request $request, ReqGroup $group, ReqNode $node)
    {
        $data = $request->validate([
            // reqNode payload
            'req_group_id' => 'required|exists:req_groups,id',
            'parent_id' => 'required|exists:req_nodes,id',
            'sort_order' => 'required|integer|min:1',
            'node' => 'required|string|max:255',
            'can_link' => 'required|boolean',

            // reqText payload
            // 'req_node_id' => 'required|exists:req_nodes,id', < only created after node is committed
            'language_id' => 'required|exists:languages,id',
            'identifier' => 'required|string|max:255',
            'text' => 'required|string',
            'is_translation' => 'required|boolean',
        ]);

        DB::transaction(function () use ($group, $data) {
            $node = ReqNode::create([
                'req_group_id' => $data['req_group_id'],
                'parent_id' => $data['parent_id'],
                'node' => $data['node'],
                'sort_order' => $data['sort_order'],
                'can_link' => $data['can_link'],
            ]);

            ReqText::create([
                'req_node_id' => $node->id,
                'language_id' => $data['language_id'],
                'identifier' => $data['identifier'],
                'text' => $data['text'],
                'is_translation' => $data['is_translation'],
            ]);

        });

        $languageId = 1;
        $groupId = $group->id;

        $structured = $svc->treeForGroup($groupId, $languageId);

        $reqGroup = ReqGroup::findOrFail($groupId);
        $title = $reqGroup->name ?? ('Requirement #'.$reqGroup->id);

        return view('admin.requirement.nodes.index', [
            'reqGroup'      => $reqGroup,
            'regGroupTitle' => $title,
            'reqGroupId'    => $groupId,
            'languageId'    => $languageId,
            'structure'     => $structured,
        ])->with('status', 'Child node successfully created');


    }
}


