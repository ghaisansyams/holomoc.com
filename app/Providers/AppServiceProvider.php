<?php

namespace App\Providers;

use App\Models\Section;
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
