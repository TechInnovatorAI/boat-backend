<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\CatalogModel;
use App\Models\Country;
use App\Models\YachtSystemNode;
use App\Models\Yacht;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class YachtDocumentController extends Controller
{
    public function index($id)
    {
        $userId = auth()->id();

        // Get the yacht with documents, only if it belongs to the current user
        $yacht = Yacht::with('documents')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        // Return only the documents
        return view('yacht.document.index', [
            'documents' => $yacht->documents,
        ]);
    }

    public function create()
    {
        $companies = CatalogCompany::select('id', 'name')->get();
        $countries = Country::select('id', 'name')->get();

        $yachtMakes = CatalogMake::select('id', 'name')
            ->with(['models' => function ($query) {
                $query->select('id', 'make_id', 'name');
            }])->get();

        return view('user.yacht.create', compact(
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

    public function show($id)
    {
        $languageId = 1; // English language
        $userId = auth()->id();

        $yacht = Yacht::with([
            'catalogItem.catalogModel.catalogMake.company',
            'yachtCrew', // calls crew list
        ])->findOrFail($id);

        $yachtData = [
            'id' => $yacht->id,
            'name' => $yacht->name,
            'buildDate' => $yacht->build_date,
            'make' => optional($yacht->catalogItem->catalogModel->catalogMake)->name,
            'model' => optional($yacht->catalogItem->catalogModel)->name,
            'itemName' => optional($yacht->catalogItem)->name,
            'manufacturer' => optional($yacht->catalogItem->catalogModel->catalogMake->company)->name,
            'country' => optional($yacht->country)->name,


            // This has been replaced by the specifications section of the database
            /*
            'systems' => $yacht->yachtSystems->map(function ($system) {
                return [
                    'name' => optional($system->catalogSystem)->name,
                    'items' => $system->yachtSystemItems->map(function ($systemItem) {
                        return [
                            'name' => optional($systemItem->catalogItem)->name,
                            'model' => optional($systemItem->catalogItem->catalogModel)->name,
                            'make' => optional($systemItem->catalogItem->catalogModel->catalogMake)->name,
                        ];
                    })->toArray(),
                ];
            })->toArray(),
            */
            'crewList' => $yacht->yachtCrew->map(function ($crewList) {
                return [
                    'id' => optional($crewList->user)->id,
                    'name' => optional($crewList->user)->first_name,
                ];
            })->toArray(),
        ];

        $rootNodes = YachtSystemNode::with(['children.children.children', 'item'])
            ->where('yacht_id', $yacht->id)
            ->whereNull('parent_id')
            ->get();


        $yachtObject = json_decode(json_encode($yachtData));

        return view('user.yacht.show', [
            'yacht' => $yachtObject,
            'userId' => $userId,
            'rootNodes' => $rootNodes,
        ]);
    }

    public function showSystem($id)
    {
        $languageId = 1; // English language
        $userId = auth()->id();

        $yacht = Yacht::select(['id', 'name'])->findOrFail($id);

        $yachtData = [
            'id' => $yacht->id,
            'name' => $yacht->name,
        ];

        $rootNodes = YachtSystemNode::with([
            'children.children.children',
            'item',
            'domain'
        ])
            ->where('yacht_id', $yacht->id)
            ->whereNull('parent_id')
            ->get();

        $yachtObject = json_decode(json_encode($yachtData));

        return view('yacht.system.show', [
            'yacht' => $yachtObject,
            'userId' => $userId,
            'rootNodes' => $rootNodes,
        ]);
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

        return view('yacht.crew.index', [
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
