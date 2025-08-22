<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\User;
use App\Models\UserSystemNode;
use App\Models\Yacht;

class YachtSystemIndex
{
    public function __invoke(User $user, Yacht $yacht)
    {
     //   abort_unless($yacht->user_id === $user->id, 404);

        $languageId = 1; // English language
        $userId = auth()->id();

        $yachtData = [
            'id' => $yacht->id,
            'name' => $yacht->name,
        ];

        $rootNodes = UserSystemNode::with([
            'children.children.children',
            'item',
            'domain'
        ])
            ->where('yacht_id', $yacht->id)
            ->whereNull('parent_id')
            ->get();

        $yachtObject = json_decode(json_encode($yachtData));

        return view('yacht.system.index', [
            'yacht' => $yachtObject,
            'userId' => $userId,
            'rootNodes' => $rootNodes,
        ]);
    }
}