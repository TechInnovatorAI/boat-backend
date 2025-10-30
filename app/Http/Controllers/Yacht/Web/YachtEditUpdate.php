<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\CatalogModel;
use App\Models\Country;
use App\Models\User;
use App\Models\Yacht;
use Illuminate\Support\Facades\Request;

class YachtEditUpdate
{
    public function __invoke(Request $request, User $user, Yacht $yacht)
    {
 //       $userId = auth()->user()->id;

        if (!$yacht) {
            abort(403, 'Unauthorized or yacht not found.');
        }

        // Validate form data
        $validated = $request->validate([
            'name' => 'required|string|max:255', // Yacht Name
            'yacht_model_id' => 'required|exists:yacht_models,id', // Must exist in yacht_models table
        ]);

        // Update yacht with validated data
        $yacht->update($validated);

        // Redirect User to show yacht page
        return redirect()
            ->route('yacht.show', ['user' => $user, 'yacht' => $yacht->id])
            ->with('success', 'Yacht updated successfully!');
    }
}