<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\SpcGroup;
use App\Models\SpcNode;
use App\Models\SpcText;
use App\Services\Specifications\SpecificationTreeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpcNodeEditUpdate
{
    public function __invoke(SpecificationTreeService $svc, Request $request, SpcGroup $group, SpcNode $node)
    {
        $languageId = 1;

        $data = $request->validate([
            // reqNode payload
         //   'req_group_id' => 'required|exists:req_groups,id',
          //  'parent_id' => 'required|exists:req_nodes,id',
           // 'sort_order' => 'required|integer|min:1',
//            'node' => 'required|string|max:255',
            'can_link' => 'required|boolean',

            // reqText payload
            // 'req_node_id' => 'required|exists:req_nodes,id', < only created after node is committed
            //'language_id' => 'required|exists:languages,id',
            'identifier' => 'required|string|max:255',
            'text' => 'required|string',
            'is_translation' => 'required|boolean',
        ]);

        DB::transaction(function () use ($group, $node, $data, $languageId) {
            $node->update([
                'spc_group_id' => $group->id,
             //   'parent_id' => $data['parent_id'],
               // 'node' => $data['node'],
              //  'sort_order' => $data['sort_order'],
                'can_link' => $data['can_link'],
            ]);

            SpcText::updateOrCreate(
                [
                'spc_node_id' => $node->id,
                'language_id' => $languageId
                ],
                [
                'identifier'     => $data['identifier'],
                'text'           => $data['text'],
                'is_translation' => $data['is_translation'],
            ]);
        });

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
        ])->with('status', 'Node successfully updated');
    }
}