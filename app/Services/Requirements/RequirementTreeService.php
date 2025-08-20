<?php

namespace App\Services\Requirements;

use App\Models\ReqGroup;
use App\Models\ReqNode;

class RequirementTreeService
{
    /** @var array */
    protected array $blocked;

    public function __construct(array $blocked = ['Requirement', 'Erfordnis', 'Erfordernis'])
    {
        $this->blocked = $blocked;
    }

    public function treeForGroup(int $reqGroupId, int $languageId = 1): array
    {
        $rootNodes = ReqNode::select('id','node','parent_id','req_group_id','sort_order', 'can_link')
            ->whereNull('parent_id')
            ->where('req_group_id', $reqGroupId)
            ->with([
                'texts' => fn($q) => $q->where('language_id', $languageId),
                'children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
                'children.children.children.children.children.texts' => fn($q) => $q->where('language_id', $languageId),
            ])
            ->orderBy('sort_order')
            ->get();

        return $rootNodes->map(fn (ReqNode $n) => $this->buildNode($n))->all();
    }

    public function clauseWithChildRequirements(int $nodeId, int $languageId = 1): array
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

    /* ===================== Helpers (internal) ===================== */

    protected function buildNode(ReqNode $node): array
    {
        $hasReqChild = $node->children->contains(fn($c) => $this->isRequirementNode($c));

        $visibleChildren = $node->children
            ->sortBy('sort_order')
            ->reject(fn($c) => $this->isRequirementNode($c)) // hide requirement children
            ->values();

        return [
            'id'                      => $node->id,
            'node'                    => $node->node,
            'has_requirements_child'  => $hasReqChild,
            'texts' => $node->texts->map(fn($text) => [
                'id' => $text->id, 'identifier' => $text->identifier, 'text' => $text->text, 'language' => $text->language_id,
            ])->values()->all(),
            'children' => $visibleChildren->map(fn(ReqNode $child) => $this->buildNode($child))->all(),
        ];
    }

    protected function isRequirementNode(ReqNode $n): bool
    {
        return $n->texts->contains(fn($t) => in_array(trim($t->identifier), $this->blocked, true));
    }
}
