<?php

namespace App\Http\Controllers\Admin\ReqNodes;

use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Services\Requirements\SpcGroupService;
use App\Services\Requirements\SpecificationTreeService;
use Illuminate\Http\Request;

class ReqNodeShow
{
    public function __invoke(SpecificationTreeService $svc, ReqGroup $group, ReqNode $node)
    {
        $languageId = 1;
        $clause = $svc->clauseWithChildRequirements($node->id, $languageId);

        return view('admin.requirement.nodes.show', [
            'clause' => $clause,
            'group' => $group,
            'node' => $node,
        ]);
    }
}