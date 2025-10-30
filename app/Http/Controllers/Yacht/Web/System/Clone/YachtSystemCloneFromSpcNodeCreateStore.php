<?php

namespace App\Http\Controllers\Yacht\Web\System\Clone;

use App\Models\SpcNode;
use App\Models\User;
use App\Models\Yacht;
use App\Services\Yacht\cloneSpcNodeToYacht;
use Illuminate\Http\Request;

class YachtSystemCloneFromSpcNodeCreateStore
{
    public function __invoke(Request $request, User $user, Yacht $yacht, SpcNode $spcNode, CloneSpcNodeToYacht $cloner) {
        // Optional authz guard if relying on yachts.user_id
        // abort_unless($yacht->user_id === $user->id, 404);

        // (Optional) confirm checkbox in your form
        // $request->validate(['confirm' => 'accepted']);

        // Clone the subtree
        $cloner->cloneSpcSubtreeToYacht($yacht->id, $spcNode->id, $request->integer('languageId', 1));

        return redirect()
            ->route('yacht.system.index', ['user' => $user, 'yacht' => $yacht])
            ->with('status', 'Template imported into yacht systems.');
    }
}