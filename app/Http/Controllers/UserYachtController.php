<?php

namespace App\Http\Controllers;

use App\Models\Clause;
use App\Models\Country;
use App\Models\Yacht;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Regulation;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserYachtController
{
    public function index()
    {
        $userId = auth()->id();

        // Find yachts belonging to the logged-in user
        $yachts = Yacht::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('user.yacht.index', [
            'yachts' => $yachts
        ]);
    }

    public function create()
    {

        $countries = Country::all();

        return view('user.yacht.create', [
            'countries' => $countries
        ]);
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'build_date' => 'required|date',
            'country_id' => 'required|integer|exists:countries,id',
        ], [
            'country__of_origin_id.required' => 'Please select a country of build.',
            'build_date.date' => 'Please enter a valid build date.',
        ]);

        // Add the logged-in user ID to the validated data
        $validated['user_id'] = auth()->id();

        $yacht = Yacht::create($validated);

        return redirect()->route('user.yacht.show', [
            'id' => $yacht->id
        ]);
    }

    public function show($id)
    {
        $languageId = 1; // English language
        $userId = auth()->id();
        $yacht = Yacht::findOrFail($id);

        return view('user.yacht.show', [
            'yacht' => $yacht,
            'userId' => $userId,
        ]);
    }

    public function edit($id)
    {
        $languageId = 1; // English language
        $userId = auth()->user()->id;
        $yacht = Yacht::findOrFail($id);


        return view('user.yacht.edit', [
            'yacht' => $yacht,
            'userId' => $userId,
        ]);
    }

    public function update(Request $request, $id)
    {
        $userId = auth()->user()->id;

        // Find yacht validate it belongs to logged-in user
        $yacht = Yacht::where('id', $id)->where('user_id', $userId)->first();

        if (!$yacht) {
            abort(403, 'Unauthorized or yacht not found.');
        }

        // Validate form data
        $validated = $request->validate([
            'name' => 'required|string|max:255', // Ensure it's an array
        ]);

        // Update yacht with validated data
        $yacht->update($validated);

        // Redirect User to show yacht page
        return redirect()
            ->route('user.yacht.show', ['id' => $yacht->id])
            ->with('success', 'Yacht updated successfully!');

    }
}
