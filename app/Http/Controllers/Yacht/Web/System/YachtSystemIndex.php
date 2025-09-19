<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtSystemIndex
{
    public function __invoke(User $user, Yacht $yacht)
    {
        abort_unless($yacht->user_id === $user->id, 404);

        $languageId = 1; // English language

        $rootNodes = YachtSystemNode::with([
            'children.children.children',
            'item:id,name',
            'spcGroup:id,name', ])
            ->where('yacht_id', $yacht->id)
            ->whereNull('parent_id')
            ->get();

        $emptyState = $rootNodes->isEmpty();

        return view('yacht.system.index', [
            'yacht' => $yacht,
            'user' => $user,
            'userId' => $user->id,
            'rootNodes' => $rootNodes,
            'emptyState' => $emptyState,
        ]);
    }
}