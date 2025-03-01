<?php

namespace App\Http\Controllers;

use App\Models\Clause;
use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ClauseController extends Controller
{
    public function index()
    {
        $clauses = Clause::orderBy('clause_ref', 'asc')->paginate(10);
        return view('clauses.index', ["clauses" => $clauses]);
    }

    public function show($id)
    {
        $regulation = Clause::findOrFail($id);
        return view('Clauses.show', ["regulation" => $regulation]);
    }

    public function create($id)
    {
        $regulation = Regulation::findOrFail($id);
        return view('clauses.create', ["regulation" => $regulation]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'clause_text' => 'required|string|max:255',
            'clause_ref' => 'required|string|max:255',
            'regulation_structure_id' => "required|integer|exists:regulation_structures,id",
            'regulation_id' => "required|integer|exists:regulations,id",
        ]);

        Clause::create($validated);

        $request->get('regulation_id');

        return redirect()->route('regulations.show', ['id' => $request->get('regulation_id')]);
    }
}
