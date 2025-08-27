<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\SpcGroup;
use App\Models\SpcNode;
use App\Services\Requirements\SpcGroupService;
use App\Services\Requirements\SpecificationTreeService;
use Illuminate\Http\Request;

class SpcNodeEdit
{
    public function __invoke(SpcGroup $group, SpcNode $node)
    {
        $languageId = 1;
        $text = $node->texts()->where('language_id', $languageId)->first();

        return view('admin.specification.nodes.edit', compact('group', 'node', 'text', 'languageId'));
    }
}