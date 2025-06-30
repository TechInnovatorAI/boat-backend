<?php

namespace App\Http\Controllers;

use App\Models\Clause;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RequirementSource;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserRegulationController
{
    public function index()
    {
        $regulations = RequirementSource::orderBy('country_id', 'asc')->paginate(10);

        return view('user.requirement.regulation.index', [
            'regulations' => $regulations
        ]);
    }

    public function show($id)
    {
        $languageId = 1; // English language
        $userId = auth()->user()->id;
        $regulation = RequirementSource::findOrFail($id);

        /*
        $clauses = DB::table('clauses')
            ->where('regulation_id', $id)
            ->where('language_id', $languageId)
            ->join('clause_texts', 'clauses.id', '=', 'clause_texts.clause_id')
            ->orderby('clauses.sort_order', 'asc')
            ->get();
        */

        $clauses = DB::table('clauses')
            ->where('regulation_id', $id)
            ->where('language_id', $languageId)
            ->join('clause_texts', 'clauses.id', '=', 'clause_texts.clause_id')
            ->leftjoin('requirements', function ($join) use ($userId) {
                $join->on('requirements.requirementable_id', '=', 'clauses.id')
                    ->where('requirements.requirementable_type', '=', 'regulation')
                    ->where('requirements.user_id', '=', $userId);
            })
            ->leftJoin('statuses', 'requirements.status_id', '=', 'statuses.id')
            ->orderby('clauses.sort_order', 'asc')
            ->get();

        return view('user.requirement.regulation.show', [
            'regulation' => $regulation,
            'clauses' => $clauses,
        ]);
    }

    public function edit($id)
    {
        $languageId = 1; // English language
        $userId = auth()->user()->id;
        $regulation = RequirementSource::findOrFail($id);

        /*
        $clauses = DB::table('clauses')
            ->where('regulation_id', $id)
            ->where('language_id', $languageId)
            ->join('clause_texts', 'clauses.id', '=', 'clause_texts.clause_id')
            ->orderby('clauses.sort_order', 'asc')
            ->get();
        */

        $clauses = DB::table('clauses')
            ->where('regulation_id', $id)
            ->where('language_id', $languageId)
            ->join('clause_texts', 'clauses.id', '=', 'clause_texts.clause_id')
            ->leftjoin('requirements', function ($join) use ($userId) {
                $join->on('requirements.requirementable_id', '=', 'clauses.id')
                    ->where('requirements.requirementable_type', '=', 'regulation')
                    ->where('requirements.user_id', '=', $userId);
            })
            ->leftJoin('statuses', 'requirements.status_id', '=', 'statuses.id')
            ->orderby('clauses.sort_order', 'asc')
            ->get();

        return view('user.requirement.regulation.edit', [
            'regulation' => $regulation,
            'clauses' => $clauses,
        ]);
    }

    public function update(Request $request, $id)
    {
        $userId = auth()->user()->id;

        $validated = $request->validate([
            'clause_id' => 'required|array', // Ensure it's an array
            'clause_id.*' => 'integer|exists:clauses,id', // Ensure team_id is an array
        ]);

        $now = Carbon::now();

        // Loop through each clause_id update requirements table
        foreach ($request->clause_id as $clauseId) {
            DB::table('requirements')->updateOrInsert(
                [
                    'user_id' => $userId,
                    'requirementable_type' => 'App\Models\Clause',
                    'requirementable_id' => $clauseId,
                ],
                [
                    'status_id' => '1',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
        }

        $languageId = 1; // English language

        $regulation = RequirementSource::findOrFail($id);
        $clauses = DB::table('clauses')
            ->where('regulation_id', $id)
            ->where('language_id', $languageId)
            ->join('clause_texts', 'clauses.id', '=', 'clause_texts.clause_id')
            ->leftjoin('requirements', function ($join) use ($userId) {
                $join->on('requirements.requirementable_id', '=', 'clauses.id')
                    ->where('requirements.requirementable_type', '=', 'regulation')
                    ->where('requirements.user_id', '=', $userId);
            })
            ->leftJoin('statuses', 'requirements.status_id', '=', 'statuses.id')
            ->orderby('clauses.sort_order', 'asc')
            ->get();

        // Return user to view regulation screen
        return view('user.requirement.regulation.show', [
            'regulation' => $regulation,
            'clauses' => $clauses,
            'success' => 'Clauses successfully assigned.'
        ]);


    }
}
