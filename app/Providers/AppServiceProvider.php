<?php

namespace App\Providers;

use App\Models\SocialLink;
use Illuminate\Support\Facades\Schema;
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
        View::composer(['layouts.app', 'portfolio.index', 'portfolio.show'], function ($view) {
            try {
                if (Schema::hasTable('social_links')) {
                    $view->with('socialLinks', SocialLink::where('is_active', true)->orderBy('sort_order')->get());
                } else {
                    $view->with('socialLinks', collect());
                }

                if (Schema::hasTable('settings')) {
                    $view->with('settings', \App\Models\Setting::pluck('value', 'key'));
                } else {
                    $view->with('settings', collect());
                }
            } catch (\Throwable $e) {
                $view->with('socialLinks', collect());
                $view->with('settings', collect());
            }
        });
    }
}
