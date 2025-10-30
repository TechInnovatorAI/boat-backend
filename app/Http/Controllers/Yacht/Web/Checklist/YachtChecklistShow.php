<?php

namespace App\Http\Controllers\Yacht\Web\Checklist;

use App\Models\Checklist;
use App\Models\User;
use App\Models\Yacht;
use Illuminate\Http\Request;

class YachtChecklistShow
{
    public function __invoke(User $user, Yacht $yacht, Checklist $checklist)
    {
        $checklist->load(['items']);

        return view('yacht.checklist.show', [
            'user'      => $user,
            'yacht'     => $yacht,
            'checklist' => $checklist,
            'items'     => $checklist->items,
        ]);
    }
}
