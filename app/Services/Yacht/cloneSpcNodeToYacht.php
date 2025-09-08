<?php

namespace App\Services\Yacht;

use App\Models\SpcNode;
use App\Models\YachtSystemNode;
use DB;

class cloneSpcNodeToYacht
{
    public function cloneSpcSubtreeToYacht(int $yachtId, int $spcRootId, int $languageId = 1): void
    {
        $map = []; // spc_node_id => new yacht_system_node_id

        DB::transaction(function () use ($yachtId, $spcRootId, $languageId, &$map) {
            $stack = [ $spcRootId ];

            // Preload all nodes in the subtree (optional optimization)
          //  $all = SpcNode::with('children')->findOrFail($spcRootId);

         //   $languageId = 1;

            $root = SpcNode::with([
                'children.children.children', // go deep enough for your max depth, or write a recursive loader
                'texts',                      // we’ll pick per-language from this collection
            ])->findOrFail($spcRootId);

            // Flatten subtree (DFS)
            $nodes = $this->flatten($root); // returns array of SpcNode in parent-before-child order

            foreach ($nodes as $spc) {
                // ensure texts are loaded on each child too (if not covered by the with above)
                if (! $spc->relationLoaded('texts')) {
                    $spc->load('texts');
                }

                // Choose the best text:
                // 1) requested language
                // 2) any text (first)
                // 3) empty string as last resort (keeps NOT NULL happy)
                $text = optional($spc->texts->firstWhere('language_id', $languageId))->text
                    ?? optional($spc->texts->first())->text
                    ?? '';

                $newParentId = $spc->parent_id ? ($map[$spc->parent_id] ?? null) : null;

                $yachtNode = YachtSystemNode::create([
                    'yacht_id'         => $yachtId,
                    'spc_node_id'      => $spc->id,              // keep reference if you want
                    'spc_node_type_id' => $spc->spc_node_type_id,
                    'source_spc_node_id' => $spc->id,             // provenance
                    'parent_id'        => $newParentId,
                    'catalog_item_id'  => $spc->catalog_item_id, // may be null
                    'node'             => $text,            // snapshot text
                    'origin'           => 'template',
                    'linkage'          => 'linked',
                ]);

                $map[$spc->id] = $yachtNode->id;
            }
        });
    }


    private function flatten(SpcNode $node): array
    {
        $out = [$node];
        foreach ($node->children as $child) {
            $out = array_merge($out, $this->flatten($child));
        }
        return $out;
    }
    /* private function flatten(SpcNode $root): array
    {
        $out = [];
        $walk = function($node) use (&$out, &$walk) {
            $out[] = $node;
            foreach ($node->children as $c) $walk($c);
        };
        $walk($root);
        return $out;
    } */

}