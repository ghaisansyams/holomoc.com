<?php

namespace App\Providers;

use App\Models\Section;
use Illuminate\Support\Facades\URL;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(UrlGenerator $url): void
    {
        // URL::forceScheme('https');
        
        view()->composer('*', function ($view) {
            $sections = Section::with(['categories' => function ($q) {
                $q->where('status', 1);
            }])
            ->where('status', 1)
            ->get();

            $currentSection  = request()->route('section');
            $currentCategory = request()->route('category');

            $view->with([
                'sections' => $sections,
                'currentSection' => $currentSection,
                'currentCategory' => $currentCategory,
            ]);
        });
    }
}
