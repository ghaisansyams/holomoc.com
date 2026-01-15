<?php

namespace App\Providers;

use App\Models\Section;
use Illuminate\Support\Facades\URL;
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
        if (request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        view()->composer('*', function ($view) {
            $sections = Section::with(['categories' => function ($q) {
                $q->where('status', 1);
            }])->where('status', 1)->get();

            $view->with('sections', $sections);
        });
    }
}
