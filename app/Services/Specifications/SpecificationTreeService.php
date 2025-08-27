<?php

namespace App\Services\Specifications;

use App\Models\SpcGroup;
use App\Models\SpcNode;

class SpecificationTreeService
{
    /** @var array */
    protected array $blocked;

    public function __construct(array $blocked = ['Requirement', 'Erfordnis', 'Erfordernis'])
    {
        $this->blocked = $blocked;
    }

    public function treeForGroup(int $spcGroupId, int $languageId = 1): array
    {
        $rootNodes = SpcNode::select('id','parent_id','spc_group_id','sort_order', 'can_link','catalog_item_id')
            ->whereNull('parent_id')
            ->where('spc_group_id', $spcGroupId)
            ->with([
                // level 0
                'item:id,name,spc_node_type_id',
                'item.type:id,name,description',
                'texts' => fn($q) => $q->where('language_id', $languageId)
                                    ->select('id','spc_node_id','identifier','text','language_id'),
                // level 1
                'children:id,parent_id,spc_group_id,sort_order,can_link,catalog_item_id',
                'children.item:id,name,spc_node_type_id',
                'children.item.type:id,name,description',
                'children.texts' => fn($q) => $q->where('language_id', $languageId)
                                                ->select('id','spc_node_id','identifier','text','language_id'),
                // level 2
                'children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
            ])
            ->orderBy('sort_order')
            ->get();

        return $rootNodes->map(fn (SpcNode $n) => $this->buildNode($n))->all();
    }

    /* ===================== Helpers (internal) ===================== */

    protected function buildNode(SpcNode $node): array
    {
        $hasSpcChild = $node->children->contains(fn($c) => $this->isSpecificationNode($c));

        $visibleChildren = $node->children
            ->sortBy('sort_order')
            ->reject(fn($c) => $this->isSpecificationNode($c)) // hide requirement children
            ->values();

        return [
            'id'        => $node->id,
            'has_child' => $hasSpcChild,

            'item'      => $node->item ? [
                'id'    => $node->item->id,
                'name'  => $node->item->name,
                'type'  => $node->item->type ? [
                    'id'          => $node->item->type->id,
                    'name'        => $node->item->type->name,
                    'description' => $node->item->type->description,
                ] : null,
            ] : null,

            'texts'     => $node->texts->map(fn($text) => [
                'id'         => $text->id,
                'identifier' => $text->identifier,
                'text'       => $text->text,
                'language'   => $text->language_id,
            ])->values()->all(),
            'children' => $visibleChildren->map(fn(SpcNode $child) => $this->buildNode($child))->all(),
        ];
    }

    protected function isSpecificationNode(SpcNode $n): bool
    {
        return $n->texts->contains(fn($t) => in_array(trim($t->identifier), $this->blocked, true));
    }
}
