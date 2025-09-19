<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\Clause;
use App\Models\UserRequirement;

class YachtRequirementController1
{
    public function index()
    {
        $userId = auth()->user()->id;
        $languageId = 1; // English language

        // Retrieve the user's requirements with related data
        // $requirements = Requirement::where('user_id', $userId)->get();

        $clauses = Clause::with(['clauseText' => function ($q) use ($languageId) {
            $q->where('language_id', $languageId);
        },
            'regulation',
            'requirements' => function ($q) use ($userId) {  // Eager load related requirements, filtered by user_id
                $q->where('user_id', $userId);
            }
        ])->get();

//        dd($clauses);

        return view('user.requirement.index', compact('clauses'));
    }

    public function show()
    {
        $user = auth()->user();

        // Retrieve the user's requirements with related data
        $requirements = UserRequirement::with(['requirementable', 'status'])
            ->where('user_id', $user->id)
            ->get();

        return view('user.requirement.show', compact('requirements'));
    }
}
