<?php

namespace App\Http\Controllers\Auth;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Spatie\Permission\Models\Permission;
use App\models\User;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
//        $this->middleware('guest')->except('logout');
    }

    public function showUserSignin()
    {
        return view('auth.signin');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($validated)) {
            $request->session()->regenerate();

            // Retrieve current_team_id from database
            $currentTeam = Auth()->user()->current_team_id;

            // if User has current_team_id then set it in session
            if ($currentTeam) {
                session(['team_id' => $currentTeam]);
            }

            // Current authenticated user
            $user = auth()->user();

            // Set permissions current team
            setPermissionsTeamId($currentTeam);

            // retrieve all permissions for user in current team
            $permissions = $user->permissions->pluck('name');

            // Store permissions in session
            session(['permissions' => $permissions]);

            // Cache the user's permissions with the team context
            Cache::store('redis')->put('spatie.permission.cache.' . $currentTeam . '.' . $user->id, $permissions, now()->addMinutes(60));

            // To check the cache for this user's permissions within the team
            $userPermissionsCache = Cache::store('redis')->get('spatie.permission.cache.' . $currentTeam . '.' . $user->id);
            //   dd($userPermissionsCache);

            // redirect User depending if an admin user or customer
            if ($user->currentTeam && $user->currentTeam->name === 'Administration') {
                return redirect()->route('admin.dashboard', ['user' => auth()->id()]);
            }

            // return redirect('/user/dashboard');

            return redirect()->route('user.dashboard.index', ['user' => auth()->id()]);
        }

        throw ValidationException::withMessages([
            'credentials' => 'Sorry, incorrect credentials.', $validated
        ]);

    }
}