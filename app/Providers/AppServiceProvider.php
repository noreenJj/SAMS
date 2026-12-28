<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Models\settings\events;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        DB::listen(function($query){
            Log::info($query->time.'millisecond for'.$query->sql);
        });

        // if($this->app->environment('production')) {
        //     URL::forceScheme('https');
        // }
        Paginator::useBootstrap();
        Paginator::defaultView('vendor.pagination.google');
        Paginator::defaultSimpleView('vendor.pagination.google-simple');
        Carbon::setLocale(config('app.locale'));
        date_default_timezone_set(config('app.timezone'));

        View::composer(['WelcomePageLayouts.welcomeHeaderMenu', 'layouts.ExhibitionTime'], function ($view) {
            $view->with('activeEvent', events::where('event_status', 1)->first());
        });
    }
}
