<?php

namespace App\Http\Controllers\Admin\SpcNodes;


use App\Models\CatalogItem;
use App\Models\SpcGroup;
use App\Models\SpcNode;
use App\Models\SpcNodeType;
use App\Services\Specifications\SpcGroupService;
use App\Services\Specifications\SpecificationTreeService;
use Illuminate\Http\Request;

class SpcNodeChildCreate
{
    public function __invoke(SpcGroup $group, SpcNode $node)
    {
        $languageId = 1;

        $siblings = $node->children()
            ->orderBy('sort_order')
            ->get();

        $nextSort = ($node->children()->max('sort_order') ?? 0) + 1;
        $nodeTypes = SpcNodeType::all();
        $catalogItems = CatalogItem::all();

        return view('admin.specification.nodes.createChild', compact('group', 'node'), [
            'group'      => $group,
            'node'       => $node,
            'nodeTypes'  => $nodeTypes,
            'catalogItems' => $catalogItems,
            'siblings' => $siblings,
            'languageId' => $languageId,
            'nextSort'   => $nextSort,
        ]);
    }
}