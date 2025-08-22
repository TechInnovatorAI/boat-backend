<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Services\Requirements\SpcGroupService;
use App\Services\Requirements\SpecificationTreeService;
use Illuminate\Http\Request;

class SpcNodeEdit
{
    public function __invoke(ReqGroup $group, ReqNode $node)
    {
        $languageId = 1;
        $text = $node->texts()->where('language_id', $languageId)->first();

        return view('admin.requirement.nodes.edit', compact('group', 'node', 'text', 'languageId'));
    }
}