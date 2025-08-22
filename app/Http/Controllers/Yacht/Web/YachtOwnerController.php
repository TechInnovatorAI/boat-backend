<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\CatalogModel;
use App\Models\Country;
use App\Models\UserSystemNode;
use App\Models\Yacht;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class YachtOwnerController extends Controller
{

    public function create()
    {
        $companies = CatalogCompany::select('id', 'name')->get();
        $countries = Country::select('id', 'name')->get();

        $yachtMakes = CatalogMake::select('id', 'name')
            ->with(['models' => function ($query) {
                $query->select('id', 'make_id', 'name');
            }])->get();

        return view('yacht.create', compact(
            'companies',
            'countries',
            'yachtMakes'
        ));
    }

    public function store(Request $request)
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

        return redirect()->route('user.yacht.show', ['id' => $yacht->id]);
    }

    public function showSystem($id)
    {

    }

    public function showCrew($id)
    {
        $languageId = 1; // English language
        $userId = auth()->id();
        $yacht = Yacht::select(['id', 'name'])->findOrFail($id);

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

        return view('yacht.crew.show', [
            'yacht' => $yachtObject,
            'userId' => $userId,
        ]);
    }

    public function edit($id)
    {
        $languageId = 1; // English language
        $userId = auth()->user()->id;
        $yacht = Yacht::findOrFail($id);
        $yachtMakes = CatalogMake::all();
        $yachtModels = CatalogModel::all();

        return view('user.yacht.edit', compact(
            'yacht',
            'userId',
            'yachtMakes',
            'yachtModels'
        ));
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
            'name' => 'required|string|max:255', // Yacht Name
            'yacht_model_id' => 'required|exists:yacht_models,id', // Must exist in yacht_models table
        ]);

        // Update yacht with validated data
        $yacht->update($validated);

        // Redirect User to show yacht page
        return redirect()
            ->route('user.yacht.show', ['id' => $yacht->id])
            ->with('success', 'Yacht updated successfully!');

    }
}
