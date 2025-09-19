<?php

namespace App\Http\Controllers\Yacht\Api;

// use App\Http\Controllers\Controller;
// use App\Models\User;
use App\Models\Yacht;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class YachtCreateStore
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'build_date' => 'required|date',
            'country_id' => 'required|integer|exists:countries,id',
            'catalog_model_id' => 'required|integer|exists:catalog_models,id',
        ]);

        // Check yachts are owned by the authenticated user
        $validated['user_id'] = $request->user()?->id ?? auth()->id();

        $yacht = Yacht::create($validated);

        return response()->json([
            'data' => $yacht->fresh(),   // reload to include defaults/casts
        ], 201);
    }
}