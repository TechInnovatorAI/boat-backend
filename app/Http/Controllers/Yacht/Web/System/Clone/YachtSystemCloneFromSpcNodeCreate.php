<?php

namespace App\Http\Controllers\Yacht\Web\System\Clone;

use App\Models\SpcGroup;
use App\Models\SpcNode;
use App\Models\User;
use App\Models\Yacht;

class YachtSystemCloneFromSpcNodeCreate
{
    public function __invoke(User $user, Yacht $yacht, SpcNode $spcNode)
    {
        // Optional defense-in-depth if still using user_id ownership:
        // abort_unless($yacht->user_id === $user->id, 404);

        // You’ll build the Blade later; for now just pass the data

        $languageId = 1;

        return view('yacht.system.clone.fromSpcNode', [
            'user'    => $user,
            'yacht'   => $yacht,
            'spcNode' => $spcNode,
            'languageId' => $languageId,
        ]);
    }
}