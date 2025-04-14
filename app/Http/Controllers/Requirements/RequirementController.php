<?php

namespace App\Http\Controllers\Requirements;

use App\Http\Controllers\Clause;
use App\Http\Controllers\User;
use App\Models\Requirement;
use Illuminate\Http\Request;

class RequirementController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::with('requirements.requirement')->find($userId);

        foreach ($user->requirements as $requirement) {
            echo "Requirement ID: " . $requirement->requirement->id;
            echo "Requirement Type: " . class_basename($requirement->requirement);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requirement = new Requirement([
            'user_id' => auth()->id(),
            'status_id' => 1, // Example status
        ]);

        $clause = Clause::find(5); // Example Clause
        $clause->requirements()->save($requirement);

    }

    /**
     * Display the specified resource.
     */
    public function show(Requirement $requirement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Requirement $requirement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Requirement $requirement)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Requirement $requirement)
    {
        //
    }
}
