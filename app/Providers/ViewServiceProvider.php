<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\Company;
use App\Models\Category;
use App\Models\StaticPage;


class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer(['front.partials.header','front.partials.footer'], function ($view) {

            $company = Cache::rememberForever('company_data', function () {
                return Company::first();
            });

        //    $categories = Cache::remember('menu_categories', 600, function () {

        //         return Category::where('status', 1)

        //             ->with([

        //                 // 🔹 Category ke sirf ACTIVE trips
        //                 'trips' => function ($q) {
        //                     $q->where('status', 1);
        //                 },

        //                 // 🔹 Subcategory sirf tab jab usme ACTIVE trip ho
        //                 'subcategories' => function ($q) {
        //                     $q->whereHas('trips', function ($t) {
        //                         $t->where('status', 1);
        //                     })
        //                     ->with([
        //                         'trips' => function ($t) {
        //                             $t->where('status', 1);
        //                         }
        //                     ]);
        //                 }

        //             ])

        //             ->get();
        //     });


            
            $static = StaticPage::get();

            $view->with(compact('company','static'));
        });
    }
}
