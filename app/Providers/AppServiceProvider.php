<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Documentation;
use Illuminate\Support\Facades\View;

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
}
  /**
   * Bootstrap any application services.
   *
   * @return void
   */
/*  public function boot() {
    $branches = array('dev', 'release', 'master');
    $folders = array();
    $folderwithfiles = array();
    foreach ($branches as $key => $branch) {
      $fobj = Documentation::select('folder')->distinct()->where('branch', $branch)->where('folder', '!=', null)->orderBy('folder', 'ASC')->get();
      foreach ($fobj as $fob) {
        $fIdobj = Documentation::select('id', 'title')->where('branch', $branch)->where('folder', $fob->folder)->get();
        $folderwithfiles[$branch][$fob->folder] = $fIdobj;
      }
      if ($fobj) {
        $folders[$branch] = $fobj;
      }
    }
    View::composer('components.main-sidebar', function ($view) use ($folders, $branches, $folderwithfiles) {
      $view->with(compact('folders', 'branches', 'folderwithfiles'));
    });
    Schema::defaultStringLength(191);
  }
}
*/