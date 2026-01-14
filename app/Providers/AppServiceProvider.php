<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        try {
            $company = \App\Models\Company::first();
            \Illuminate\Support\Facades\View::share('company', $company);
            $staticPages = \App\Models\StaticPage::all();
            \Illuminate\Support\Facades\View::share('staticPages', $staticPages);
            $footerGallery = \App\Models\Gallery::where('type', 'photo')->where('status', 1)->orderBy('id', 'DESC')->limit(6)->get();
            \Illuminate\Support\Facades\View::share('footerGallery', $footerGallery);
        } catch (\Exception $e) {
            // Handle incomplete DB setup or migration
        }

        DB::listen(function ($query) {
            // Log only slow queries (example: > 100ms)
            if ($query->time > 100) {
                Log::channel('daily')->info('⏳ Slow Query Detected:', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time' => $query->time . ' ms',
                ]);
            }
        });
    }
}
