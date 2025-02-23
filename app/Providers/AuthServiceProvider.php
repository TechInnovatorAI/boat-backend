<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;
use Illuminate\Container\Foundation\CachesRoutes;
// use Laravel\Socialite\Facades\Socialite;
// use App\Support\Socialite\SignInWithAppleProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // if (!$this->app->routesAreCached()) {
      //  Passport::routes();
        // }

        // Socialite::extend('apple', function () {
        //     return Socialite::buildProvider(
        //         SignInWithAppleProvider::class,
        //         config('services.apple'),
        //     );
        // });
    }
}
