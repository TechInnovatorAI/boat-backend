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
        $rootNodes = SpcNode::select('id','name','parent_id','spc_group_id','sort_order', 'can_link','catalog_item_id')
            ->whereNull('parent_id')
            ->where('spc_group_id', $spcGroupId)
            ->with([
                'type',
                'item',
                'texts' => fn($q) => $q->where('language_id', $languageId),
                'children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
            ])
            ->orderBy('sort_order')
            ->get();

        return $rootNodes->map(fn (SpcNode $n) => $this->buildNode($n))->all();
    }

    /* public function clauseWithChildSpecifications(int $nodeId, int $languageId = 1): array
    {

        $node = ReqNode::with([
            'texts'          => fn($q) => $q->where('language_id', $languageId),
            'children'       => fn($q) => $q->whereHas('texts', fn($t) => $t->whereIn('identifier', $this->blocked))
                ->orderBy('sort_order'),
            'children.texts' => fn($q) => $q->where('language_id', $languageId),
        ])->findOrFail($nodeId);

        return [
            'id'    => $node->id,
            'node'  => $node->node,
            'can_link' => $node->can_link,
            'texts' => $node->texts->map(fn($t) => [
                'id'        => $t->id,
                'identifier' => $t->identifier,
                'text'      => $t->text,
                'language'  => $t->language_id,
            ])->values()->all(),

            // children of the nodes in this controller are the requirement checklist
            'children' => $node->children->map(fn(ReqNode $child) => [
                'id'    => $child->id,
                'node'  => $child->node,
                'can_link' => $child->can_link,
                'texts' => $child->texts->map(fn($t) => [
                    'id'            => $t->id,
                    'identifier'    => $t->identifier,
                    'text'          => $t->text,
                    'language'      => $t->language_id,
                ])->values()->all(),
            ])->values()->all(),
        ];
    }
*/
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
            'name'      => $node->name,
            'has_child' => $hasSpcChild,
            'item'      => $node->item ? [
                'id'    => $node->item->id,
                'name'  => $node->item->name,
            ] : null,
            'type'      => $node->type ? [
                'id'    => $node->type->id,
                'name'  => $node->type->name,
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
