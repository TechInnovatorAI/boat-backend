<?php

namespace App\Http\Controllers\Yacht\Web\Checklist;

use App\Models\Checklist;
use App\Models\User;
use App\Models\Yacht;

class YachtChecklistIndex
{
    public function __invoke(User $User, Yacht $yacht)
    {
        $checklists = Checklist::withCount('items')->get();

        return view('yacht.checklist.index', [
            'checklists' => $checklists,
            'yacht' => $yacht,
            'user' => $User,
        ]);
    }
}
