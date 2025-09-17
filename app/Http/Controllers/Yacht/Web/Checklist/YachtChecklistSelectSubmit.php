<?php

namespace App\Http\Controllers\Yacht\Web\Checklist;

use App\Models\Checklist;
use App\Models\User;
use App\Models\Yacht;
use Illuminate\Http\Request;

class YachtChecklistSelectSubmit
{
    public function __invoke(User $user, Yacht $yacht, Request $request)
    {
        $data = $request->validate([
            'checklist_id' => 'required|exists:checklists,id',
        ]);

        return redirect()->route('yacht.checklist.show', [
            'user'      => $user->id,
            'yacht'     => $yacht->id,
            'checklist' => $data['checklist_id'],
        ]);
    }
}
