<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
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
        Paginator::useBootstrap();
        $this->loadSiteSettings();
    }

    /**
     * Settings saved in the admin replace the defaults of config/system.php
     */
    private function loadSiteSettings(): void
    {
        try {
            $settings = DB::table('site_settings')->pluck('value', 'key');
        } catch (\Throwable $e) {
            return; // no database or no table yet, for example while building
        }

        foreach ($settings as $key => $value) {
            config(['system.' . $key => $value]);
        }
    }
}
