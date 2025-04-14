<?php

namespace App\Http\Controllers\Requirements;

use App\Models\Clause;
use App\Models\ClauseText;
use App\Models\Country;
use App\Models\Language;
use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use function App\Http\Controllers\redirect;


class RegulationController extends Controller
{
    public function __construct()
    {
    }

    public function index()
    {
        $regulations = Regulation::orderBy('country_id', 'asc')->paginate(10);

        return view('admin.requirement.regulation.index', [
            'regulations' => $regulations
        ]);
    }

    public function show($id)
    {

        $languageId = 1; // English language

        $regulation = Regulation::findOrFail($id);
        $clauses = Clause::where('regulation_id', $id)->get();
        $clauseTexts = [];

        foreach ($clauses as $clause) {
            $clauseTexts[$clause->id] = ClauseText::where('clause_id', $clause->id)
                ->where('language_id', $languageId)
                ->get();
        };

        return view('admin.requirement.regulation.show', [
            'regulation' => $regulation,
            'clauses' => $clauses,
            'clauseTexts' => $clauseTexts,
        ]);
    }

    public function create()
    {
        $countries = Country::all();
        $languages = Language::all();

        return view('admin.requirement.regulation.create', [
            'languages' => $languages,
            'countries' => $countries
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'regulator' => 'required|string|max:255',
            'country_id' => 'required|integer|exists:countries,id',
            'version' => 'required|string|max:255',
            'issue_date' => 'required|string|max:255',
            'deprecate_date' => 'string|max:255',
            'current' => 'boolean',
            'language_id' => 'required|integer|exists:languages,id',
            'url' => 'required|string|max:255',
        ]);

        Regulation::create($validated);

        return redirect()->route('admin.regulations.index');
    }
}