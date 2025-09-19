<?php

namespace App\Http\Controllers\Yacht\Web\Document;

use App\Models\User;
use App\Models\Yacht;
use App\Models\YachtSystemNode;

class YachtDocumentIndex
{
    public function __invoke(User $user, Yacht $yacht)
    {

        // Optional: ensure this yacht belongs to the user in the route
        if (property_exists($yacht, 'user_id')) {
            abort_unless((int)$yacht->user_id === (int)$user->id, 403, 'Not your yacht.');
        }

        $rootNodes = YachtSystemNode::with([
           // 'children.children.children',
            'item:id,name',
            'spcGroup:id,name',
            'measures',
            'measures.inputUom'
        ])
            ->where('yacht_id', $yacht->id)
            ->whereIn('spc_group_id', [12])
            ->whereNull('parent_id')
            ->get();

     //   dd($rootNodes);

        $emptyState = $rootNodes->isEmpty();

        return view('yacht.document.index', [
            'user'      => $user,
            'yacht'     => $yacht,
            'rootNodes' => $rootNodes,
            'emptyState' => $emptyState,
        ]);
    }
}