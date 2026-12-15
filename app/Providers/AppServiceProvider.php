<?php

namespace App\Providers;

use App\Models\Game;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Category;
use App\Models\GameRent;
use App\Models\GameOrder;
use App\Models\DigitalProduct;
use App\Models\DigitalProductOrder;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Cache;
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
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
        
        view()->composer('*', function ($view) {
            $sections = Cache::remember('nav_sections', 300, function () {
                return Section::with(['categories' => function ($q) {
                    $q->where('status', 1)->orderBy('order', 'ASC');
                }])
                ->where('status', 1)
                ->orderBy('order', 'ASC')
                ->get();
            });

            $footerSections = Cache::remember('footer_sections', 300, function () {
                return Section::where('status', 1)->orderBy('order', 'ASC')->limit(4)->get();
            });

            $setting = Cache::remember('app_setting', 300, function () {
                return Setting::where('status', 1)->first();
            });

            $currentSection  = request()->route('section');
            $currentCategory = request()->route('category');

            $isAdmin = request()->is('admin*');

            $gameOrderCount = $isAdmin ? GameOrder::where('order_status', 0)->where('status', 1)->count() : 0;
            $gameRentCount = $isAdmin ? GameRent::where('order_status', 0)->where('status', 1)->count() : 0;
            $digitalProductOrderCount = $isAdmin ? DigitalProductOrder::where('order_status', 0)->where('status', 1)->count() : 0;
            $inquiryCount = $isAdmin ? Inquiry::where('status', 1)->count() : 0;

            $keywords = Cache::remember('meta_keywords', 600, function () {
                return collect()
                    ->merge(Section::where('status', 1)->pluck('name'))
                    ->merge(Category::where('status', 1)->pluck('name'))
                    ->merge(Product::where('status', 1)->pluck('name'))
                    ->merge(DigitalProduct::where('status', 1)->pluck('name'))
                    ->merge(Game::where('status', 1)->pluck('name'))
                    ->merge(Service::where('status', 1)->pluck('title'))
                    ->filter()
                    ->unique()
                    ->take(30)
                    ->implode(', ');
            });

            $view->with([
                'sections' => $sections,
                'footerSections' => $footerSections,
                'setting' => $setting,
                'currentSection' => $currentSection,
                'currentCategory' => $currentCategory,
                'gameOrderCount' => $gameOrderCount,
                'gameRentCount' => $gameRentCount,
                'digitalProductOrderCount' => $digitalProductOrderCount,
                'inquiryCount' => $inquiryCount,
                'metaKeywords' => $keywords,
            ]);
        });
    }
}
