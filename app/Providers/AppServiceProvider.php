<?php

namespace App\Providers;

use App\Models\Section;
use App\Models\Setting;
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

            $footerSections = Section::where('status', 1)
                ->inRandomOrder()
                ->limit(4)
                ->get();

            $setting = Setting::where('status', 1)->first();

            $currentSection  = request()->route('section');
            $currentCategory = request()->route('category');

            $view->with([
                'sections' => $sections,
                'footerSections' => $footerSections,
                'setting' => $setting,
                'currentSection' => $currentSection,
                'currentCategory' => $currentCategory,
            ]);
        });
    }
}
