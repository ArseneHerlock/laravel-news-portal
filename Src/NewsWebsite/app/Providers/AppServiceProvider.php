<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Language;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $shared = [
                'globalMenuCategories' => collect(),
                'globalLanguages' => collect(),
                'globalSettings' => [],
            ];

            try {
                if (Schema::hasTable('categories')) {
                    $shared['globalMenuCategories'] = Category::where('status', true)
                        ->where('show_on_menu', true)
                        ->orderBy('order')
                        ->take(7)
                        ->get();
                }
                if (Schema::hasTable('languages')) {
                    $shared['globalLanguages'] = Language::where('status', true)->get();
                }
                if (Schema::hasTable('settings')) {
                    $shared['globalSettings'] = Setting::pluck('value', 'key')->all();
                }
            } catch (\Throwable) {
                //
            }

            $view->with($shared);
        });
    }
}