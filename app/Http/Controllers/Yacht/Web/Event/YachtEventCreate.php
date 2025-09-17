<?php

namespace App\Http\Controllers\Yacht\Web\Event;

use App\Models\Checklist;
use App\Models\User;
use App\Models\Yacht;

class YachtEventCreate
{
    public function __invoke(User $User, Yacht $yacht)
    {
        $userId = auth()->id();
        $yachtId = $yacht->id;

        $checklists = Checklist::all();


        return view('yacht.event.create', [
            'checklists' => $checklists,
            'yacht' => $yacht,
            'user' => $User,
        ]);
    }
}
