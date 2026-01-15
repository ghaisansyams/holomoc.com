<?php

namespace App\Providers;

use App\Models\Section;
use Illuminate\Support\Facades\App;
use Illuminate\Routing\UrlGenerator;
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
    public function boot(UrlGenerator $url)
    {
        if (App::environment('local')) {
            $url->forceScheme('http');
        } else {
            $url->forceScheme('https');
        }

        view()->composer('*', function ($view) {
            $sections = Section::with(['categories' => function ($q) {
                $q->where('status', 1);
            }])->where('status', 1)->get();

            $view->with('sections', $sections);
        });
    }
}
