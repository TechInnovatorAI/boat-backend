<?php

namespace App\Http\Controllers\Yacht\Web\Yacht;

use App\Models\User;
use App\Models\Yacht;
use Illuminate\Http\Request;

class YachtCreateStore
{
    public function __invoke(Request $request, User $user, Yacht $yacht)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'build_date' => 'required|date',
            'country_id' => 'required|integer|exists:countries,id',
            'catalog_model_id' => 'required|integer|exists:catalog_models,id',
        ]);

        $validated['user_id'] = $userId;

        $yacht = Yacht::create($validated);

        return redirect()->route('yacht.show', ['user' => $user,'yacht' => $yacht]);
    }
}