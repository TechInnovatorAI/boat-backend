<?php

namespace App\Http\Controllers\Yacht\Web\Checklist;

use App\Models\Checklist;
use App\Models\User;
use App\Models\Yacht;
use Illuminate\Http\Request;

class YachtChecklistSelectForm
{
    public function __invoke(User $user, Yacht $yacht)
    {
        $checklists = Checklist::all();

        return view('yacht.checklist.select', [
            'checklists' => $checklists,
            'yacht' => $yacht,
            'user' => $user,
        ]);
    }
}
