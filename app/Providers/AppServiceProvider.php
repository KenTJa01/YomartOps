<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $menus = app()->call('App\\Http\\Controllers\\MenuController@getUserMenus', [
                    'userId' => Auth::id(),
                ]);
                $view->with('sidebarMenus', $menus);
            }
        });
    }
}
