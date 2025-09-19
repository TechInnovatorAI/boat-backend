<?php

namespace App\Http\Controllers\Admin\ReqNodes;

use App\Models\ReqChkNode;
use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Services\Requirements\RequirementTreeService;
use Illuminate\Http\Request;

class ReqNodesIndex
{
    public function __invoke(RequirementTreeService $svc, ReqGroup $group, ReqNode $parent)
    {
        $languageId = 1;

        $groupId = $group->id;

        // Build node tree
        $structured = $svc->treeForGroup($groupId, $languageId);

        // Collect all node IDs present in this tree
        $ids = self::collectIds($structured);

        // Get counts of req checks per node
        $counts = ReqChkNode::whereIn('req_node_id', $ids)
            ->selectRaw('req_node_id, COUNT(*) as c')
            ->groupBy('req_node_id')
            ->pluck('c', 'req_node_id')
            ->all();

        // Tag each node with has_checks / req_chks_count
        self::tagChecks($structured, $counts);

        $title = $group->name ?? ('Requirement #'.$group->id);

        return view('admin.requirement.nodes.index', [
            'group'         => $group,
            'parent'        => $parent,
            'regGroupTitle' => $title,
            'reqGroupId'    => $groupId,
            'languageId'    => $languageId,
            'structure'     => $structured,
        ]);
    }

    private static function collectIds(array $nodes): array
    {
        $ids = [];
        foreach ($nodes as $n) {
            if (isset($n['id'])) $ids[] = $n['id'];
            if (!empty($n['children'])) {
                $ids = array_merge($ids, self::collectIds($n['children']));
            }
        }
        return array_values(array_unique($ids));
    }

    private static function tagChecks(array &$nodes, array $counts): void
    {
        foreach ($nodes as &$n) {
            $count = (int)($counts[$n['id']] ?? 0);
            $n['req_chks_count'] = $count;
            $n['has_checks']     = $count > 0;
            if (!empty($n['children'])) {
                self::tagChecks($n['children'], $counts);
            }
        }
    }
}
