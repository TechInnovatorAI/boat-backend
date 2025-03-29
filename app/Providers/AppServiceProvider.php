<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Documentation;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use App\Models\Team;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(\L5Swagger\L5SwaggerServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Automatically set team ID for permissions
        //  if (auth()->check()) {
        //     setPermissionsTeamId(auth()->user()->current_team_id);
        // }

        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();

                // Get all team IDs from the user's roles
                $teamIds = DB::table('model_has_roles')
                    ->where('model_has_roles.model_id', $user->id)
                    ->pluck('team_id')
                    ->unique();

                // Retrieve the actual team records for Authenticated user
                $switchUserTeams = Team::whereIn('id', $teamIds)->get();

                $view->with('switchUserTeams', $switchUserTeams); // Share the teams with all views
            }
        });
    }
}