<?php

namespace App\Http\Controllers\Yacht\Web\Measure;

use App\Models\User;
use App\Models\Yacht;
use App\Models\YachtMeasure;

class YachtMeasureIndex
{
    public function __invoke(User $user, Yacht $yacht)
    {
        $userId = auth()->id();

        $yachtMeasures = YachtMeasure::with('catalogMeasure:id,name,symbol')
            ->where('yacht_id', $yacht->id)
            ->get()
            ->sortBy('catalogMeasure.name')
            ->values();

        return view('yacht.measure.index', [
            'yacht' => $yacht,
            'userId' => $userId,
            'yachtMeasures' => $yachtMeasures,
        ]);
    }

}