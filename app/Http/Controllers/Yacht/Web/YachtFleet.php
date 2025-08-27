<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\User;
use App\Models\Yacht;

class YachtFleet
{
    public function __invoke(User $User, Yacht $yacht)
    {
        $userId = auth()->id();

        // Find yachts belonging to the logged-in user
        $yachts = Yacht::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('yacht.fleet.index', [
            'yachts' => $yachts
        ]);
    }
}