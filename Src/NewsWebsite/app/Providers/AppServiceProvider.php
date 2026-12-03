<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Language;
use App\Services\SiteSettingsService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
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
    public function boot(SiteSettingsService $settingsService): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();

        View::composer(['layouts.*', 'public.*', 'auth.*', 'portal.*'], function ($view) use ($settingsService) {
            try {
                $catRows = Cache::remember('huit.menu_categories', 300, fn () => Category::where('status', true)
                    ->where('show_on_menu', true)
                    ->orderBy('order')
                    ->take((int) config('huit.limits.menu_categories', 7))
                    ->get(['id', 'name', 'slug'])
                    ->map(fn ($c) => $c->only(['id', 'name', 'slug']))
                    ->all());

                $langRows = Cache::remember('huit.languages', 300, fn () => Language::where('status', true)
                    ->get(['id', 'name', 'code', 'direction'])
                    ->map(fn ($l) => $l->only(['id', 'name', 'code', 'direction']))
                    ->all());

                $menuCategories = Category::hydrate($catRows);
                $languages = Language::hydrate($langRows);
            } catch (\Throwable) {
                $menuCategories = collect();
                $languages = collect();
            }

            $view->with([
                'globalMenuCategories' => $menuCategories,
                'globalLanguages' => $languages,
                'globalSettings' => $settingsService->all(),
            ]);
        });
    }
}
