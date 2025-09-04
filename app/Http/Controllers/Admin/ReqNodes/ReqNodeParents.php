<?php

namespace App\Http\Controllers\Admin\ReqNodes;

use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Models\ReqText;
use Illuminate\Http\Request;

class ReqNodeParents
{
    public function __invoke(ReqGroup $group)
    {

        $languageId = 1;

        $parents = $group->nodes()
            ->whereNull('parent_id')
            ->addSelect([
                'text' => ReqText::select('text')
                    ->whereColumn('req_node_id', 'req_nodes.id')
                    ->where('language_id', $languageId)
                    ->orderBy('id')
                    ->limit(1)
            ])
            ->orderBy('sort_order')
            ->get(['id','req_group_id','parent_id','sort_order']);

        return view('admin.requirement.parents.index', [
                'group' => $group,
                'parents' => $parents,
            ]
        );

    }

}
