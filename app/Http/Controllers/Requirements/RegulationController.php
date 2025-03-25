<?php

namespace App\Http\Controllers\Requirements;

use App\Models\Country;
use App\Models\Language;
use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use function App\Http\Controllers\redirect;


class RegulationController extends Controller
{
    public function __construct()
    {
    }

    public function index()
    {
        $regulations = Regulation::orderBy('country_id', 'asc')->paginate(10);

        return view('regulations.index', ["regulations" => $regulations]);
    }

    public function show($id)
    {
        $regulation = Regulation::findOrFail($id);
        return view('regulations.show', ["regulation" => $regulation]);
    }

    public function create()
    {
        $countries = Country::all();
        $languages = Language::all();
        return view('regulations.create')->with(['languages' => $languages, 'countries' => $countries]);
        //       return view('regulations.create')->with('languages', $languages);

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

        return redirect()->route('regulations.index');
    }
}
