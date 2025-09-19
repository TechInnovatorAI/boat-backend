<?php

namespace App\Http\Controllers\Admin\ReqNodes;

use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Models\ReqText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReqNodeParentCreateStore
{
    public function __invoke(Request $request, ReqGroup $group)
    {

        $data = $request->validate([
            // reqNode payload
            'node' => 'required|string|max:255',
            'can_link' => 'required|boolean',

            // reqText payload
            'language_id' => 'required|exists:languages,id',
            'identifier' => 'required|string|max:255',
            'text' => 'required|string',
            'is_translation' => 'required|boolean',
        ]);

        DB::transaction(function () use ($group, $data) {
            $node = ReqNode::create([
                'req_group_id' => $group->id,
                'parent_id' => null,
                'node' => $data['node'],
                'sort_order' => 0,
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

        return redirect()->route('requirement.node.parents', ['group' => $group->id])
            ->with('status', 'Requirement Parent Node successfully created.');
    }
}


