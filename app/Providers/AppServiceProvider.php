<?php

namespace App\Providers;

use App\Models\Inquiry;
use App\Models\Section;
use App\Models\Setting;
use App\Models\GameRent;
use App\Models\GameOrder;
use App\Models\DigitalProductOrder;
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
        URL::forceScheme('https');
        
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

            $gameOrderCount = GameOrder::where('order_status', 0)->where('status', 1)->count();
            $gameRentCount = GameRent::where('order_status', 0)->where('status', 1)->count();
            $digitalProductOrderCount = DigitalProductOrder::where('order_status', 0)->where('status', 1)->count();
            $inquiryCount = Inquiry::where('verification_status', 0)->where('status', 1)->count();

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
            ]);
        });
    }
}
