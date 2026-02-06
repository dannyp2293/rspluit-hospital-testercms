<?php

namespace App\Providers;

use App\Models\SettingMetaSeo;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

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
        if (!Session::has('locale')) {
            Session::put('locale', config('app.locale')); // akan jadi 'id' jika dari .env
            Session::put('countryName', 'Indonesia');
        }

        App::setLocale(Session::get('locale')); // ini penting agar Laravel tahu locale saat ini
	    Carbon::setLocale(App::getLocale());

        if (Schema::hasTable('setting_meta_seos')) {
            View::share([
                'settingMetaSeo' => SettingMetaSeo::first()
            ]);
        } else {
            View::share([
                'settingMetaSeo' => null
            ]);
        }

        Paginator::useBootstrap();
    }
}
