<?php

namespace App\Http\Controllers\Admin\ReqNodes;

use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Services\Requirements\RequirementTreeService;
use Illuminate\Http\Request;

class ReqNodeShow
{
    public function __invoke(ReqGroup $group, ReqNode $parent, ReqNode $node)
    {
        $languageId = 1;

        // Load ONLY the node + its texts (single language)
        $node->load([
            'texts' => function ($q) use ($languageId) {
                $q->select('id','req_node_id','identifier','text','language_id')
                    ->when($languageId, fn($qq) => $qq->where('language_id', $languageId))
                    ->orderBy('id');
            },
        ]);

        // Load req checks separately
        $reqChks = $node->reqChks()
            ->select('id','req_node_id','text','sort_order')
            ->orderBy('sort_order')
            ->get();

        return view('admin.requirement.nodes.show', [
            'group' => $group,
            'parent' => $parent,
            'node' => $node,
            'reqChks' => $reqChks,
        ]);
    }
}