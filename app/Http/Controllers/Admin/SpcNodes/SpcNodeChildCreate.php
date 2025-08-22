<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Services\Requirements\SpcGroupService;
use App\Services\Requirements\SpecificationTreeService;
use Illuminate\Http\Request;

class SpcNodeChildCreate
{
    public function __invoke(ReqGroup $group, ReqNode $node)
    {
        $languageId = 1;

        $siblings = $node->children()
            ->orderBy('sort_order')
            ->get();

        $nextSort = ($node->children()->max('sort_order') ?? 0) + 1;

        return view('admin.requirement.nodes.createChild', compact('group', 'node'), [
            'group'      => $group,
            'node'       => $node,
            'siblings' => $siblings,
            'languageId' => $languageId,
            'nextSort'   => $nextSort,
        ]);
    }
}