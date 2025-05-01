<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Yacht;
use App\Models\YachtMake;
use App\Models\YachtModel;
use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserYachtController extends Controller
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
        $companies = Company::all();
        $countries = Country::all();
        $yachtMakes = YachtMake::all();
        $yachtModels = YachtModel::all();

        return view('user.yacht.create', [
            'companies' => $companies,
            'countries' => $countries,
            'yachtMakes' => $yachtMakes,
            'yachtModels' => $yachtModels,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'build_date' => 'required|date',
            'country_id' => 'required|integer|exists:countries,id',
        ]);

        $userId = auth()->id();

        // Check if custom make/model is being used
        $customMake = $request->input('custom_make');
        $customModel = $request->input('custom_model');

        if ($customMake && $customModel) {
            // Get or create the dummy company
            $inputCompanyName = trim($request->input('company_name'));

            if ($inputCompanyName) {
                // Use custom company if user entered one
                $company = Company::firstOrCreate(
                    ['name' => $inputCompanyName],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            } else {
                // Fallback to dummy company
                $company = Company::firstOrCreate(
                    ['name' => 'Custom / Unknown'],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }

            // Create or find the make
            $make = YachtMake::firstOrCreate(
                ['make' => $customMake],
                ['company_id' => $company->id]
            );

            // Create or find the model
            $model = YachtModel::firstOrCreate(
                ['model' => $customModel, 'make_id' => $make->id],
                ['company_id' => $company->id, 'created_by_user_id' => $userId]
            );

            $validated['make_id'] = $make->id;
            $validated['model_id'] = $model->id;

        } else {
            // If using standard make/model, validate those
            $request->validate([
                'make_id' => 'required|exists:yacht_makes,id',
                'model_id' => 'required|exists:yacht_models,id',
            ]);

            $validated['make_id'] = $request->make_id;
            $validated['model_id'] = $request->model_id;
        }

        $validated['user_id'] = $userId;

        $yacht = Yacht::create($validated);

        return redirect()->route('user.yacht.show', ['id' => $yacht->id]);
    }

    public function show($id)
    {
        $languageId = 1; // English language
        $userId = auth()->id();
        $yacht = Yacht::findOrFail($id);

        // dd($yacht);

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
        $yachtMakes = YachtMake::all();
        $yachtModels = YachtModel::all();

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
