<?php

namespace App\Services\Specifications;

use App\Models\SpcNode;

class SpcNodeService
{
    public function getParentSpcNodes($perPage = 100)
    {
        return SpcNode::whereNull('parent_id')
        ->orderBy('sort_order', 'asc')
        ->paginate($perPage);
    }

    public function getParentSpcNodesByGroup(int $groupId, $perPage = 100, ?int $languageId = null)
    {
        return SpcNode::query()
            ->select('id','spc_group_id','parent_id','sort_order','can_link','catalog_item_id')
            ->parents()
            ->with([
                // CatalogItem and nested SpcNodeType
                'item:id,name,spc_node_type_id',
                'item.type:id,name,description',

                // Texts (optionally filter by language)
                'texts' => function ($q) use ($languageId) {
                    if ($languageId) {
                        $q->where('language_id', $languageId);
                    }
                    $q->select('id','spc_node_id','identifier','text','language_id');
                },
            ])
            ->forGroup($groupId)
            ->orderBy('sort_order')
            ->paginate($perPage);
    }
}
