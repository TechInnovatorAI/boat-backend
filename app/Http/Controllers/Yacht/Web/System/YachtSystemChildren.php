<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtSystemChildren
{
    public function __invoke(User $user, Yacht $yacht, YachtSystemNode $parent)
    {
        abort_unless($yacht->user_id === $user->id, 404);

        $languageId = 1; // English language

        $rootNodes = YachtSystemNode::with([
            'children.children.children',
            'item:id,name',
            'spcGroup:id,name', ])
            ->where('yacht_id', $yacht->id)
            ->where('id', $parent->id)
            ->whereNull('parent_id')
            ->get();

        $emptyState = $rootNodes->isEmpty();

        return view('yacht.system.children', [
            'yacht' => $yacht,
            'user' => $user,
            'parent' => $parent,
            'userId' => $user->id,
            'rootNodes' => $rootNodes,
            'emptyState' => $emptyState,
        ]);
    }
}