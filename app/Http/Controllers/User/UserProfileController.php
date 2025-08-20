<?php

namespace App\Http\Controllers\User;

use App\Models\Country;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    public function show()
    {
        // Get the authenticated user
        $user = Auth::user();
        $roles = $user->getRoleNames();
        $permissions = $user->getPermissionNames();

        // Return a view and pass the user data
        return view('user.profile.show', compact('user'), [
            'roles' => $roles,
            'permissions' => $permissions
        ]);
    }

    public function edit()
    {
        // Get the authenticated user
        $user = Auth::user();
        $roles = $user->getRoleNames();
        $permissions = $user->getPermissionNames();
        $countries = Country::all();
        $languages = Language::all();

        // Return a view and pass the user data
        return view('user.profile.edit', compact('user'), [
            'roles' => $roles,
            'permissions' => $permissions,
            'countries' => $countries,
            'languages' => $languages
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'title' => 'string|nullable|max:255',
            'first_name' => 'string|nullable|max:255',
            'last_name' => 'string|nullable|max:255',
            'display_name' => 'string|nullable|max:255',
            'dob' => 'nullable|date',
            'country_id' => 'required|exists:countries,id',
            'gender' => 'string|nullable|in:male,female',
            'language_id' => 'required|integer|exists:languages,id',
        ]);

        $validated = $request->all();
        $user->update($validated);

        return redirect('/profile')->with([
            'status' => 'User updated successfully'
        ]);

    }
}

