<?php

namespace App\Http\Controllers\Yacht\Web\Crew;

use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtCrewIndex
{
    public function __invoke(User $user, Yacht $yacht)
    {
        $languageId = 1; // English language
        $userId = auth()->id();
        $yachtId = $yacht->id;

        $yacht = Yacht::select(['id', 'name'])->findOrFail($yachtId);

        $yachtData = [
            'id' => $yacht->id,
            'name' => $yacht->name,
            'crewList' => $yacht->yachtCrew->map(function ($crewList) {
                return [
                    'id' => optional($crewList->user)->id,
                    'name' => optional($crewList->user)->first_name,
                ];
            })->toArray(),
        ];

        $yachtObject = json_decode(json_encode($yachtData));

        return view('yacht.crew.index', [
            'yacht' => $yachtObject,
            'userId' => $userId,
        ]);
    }
}