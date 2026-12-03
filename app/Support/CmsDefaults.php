<?php

namespace App\Support;

/**
 * What the site shows before anyone edits it in the CMS, in the current language (English by default).
 * Strings go through __() so lang/id.json supplies the Indonesian version. Anything here can be overridden from /admin.
 */
class CmsDefaults
{
    public static function for(string $key): array
    {
        return match ($key) {
            'home' => self::home(),
            'nav' => self::nav(),
            'brand' => self::brand(),
            'contact' => self::contact(),
            default => [],
        };
    }

    public static function home(): array
    {
        $c = config('holomoc');
        $tx = fn (array $rows, array $keys) => array_map(function ($r) use ($keys) {
            foreach ($keys as $k) {
                if (isset($r[$k])) $r[$k] = __($r[$k]);
            }
            return $r;
        }, $rows);

        return [
            'hero' => [
                'eyebrow' => __('Creative technology since :year', ['year' => $c['founded']]),
                'title' => __('Immersive {AI} Integrator'),
                'lede' => __($c['lede']),
                'image' => '',
                'video_url' => '',
                'cta_primary' => ['label' => __('Explore the catalog'), 'href' => '#catalog'],
                'cta_secondary' => ['label' => __('Find my solution'), 'href' => '#finder'],
                'chips' => [__('Concept to execution on site'), __('Jakarta, Indonesia')],
            ],
            'blocks' => [
                ['type' => 'pillars', 'visible' => true, 'eyebrow' => '', 'title' => '', 'text' => '', 'items' => array_map(fn ($p) => ['title' => __($p['title']), 'text' => __($p['text']), 'icon' => $p['icon'], 'href' => '/' . $p['href']], $c['pillars'])],
                ['type' => 'stats', 'visible' => true, 'items' => $tx($c['stats'], ['label', 'suffix'])],
                ['type' => 'featured', 'visible' => true, 'eyebrow' => __('Featured solutions'), 'title' => __('Ready to deploy products, each with its own microsite.'), 'text' => __('Open any solution to see how it works, what it needs and how to start, then add it to your shortlist.'), 'products' => []],
                ['type' => 'categories', 'visible' => true, 'eyebrow' => __('Browse the catalog'), 'title' => __('Five ways to start.'), 'text' => ''],
                ['type' => 'finder', 'visible' => true, 'eyebrow' => __('Solution finder'), 'title' => __('Tell us the goal. We will shortlist the fit.'), 'text' => ''],
                ['type' => 'services', 'visible' => true, 'eyebrow' => __('What we do'), 'title' => __('One integrator for the whole experience.'), 'text' => \Illuminate\Support\Str::limit(__($c['about']), 235), 'items' => $tx($c['services'], ['title', 'text'])],
                ['type' => 'projects', 'visible' => true, 'eyebrow' => __('Featured projects'), 'title' => __('Other works from the studio.'), 'text' => '', 'products' => []],
                ['type' => 'clients', 'visible' => true, 'eyebrow' => __('Our clients'), 'title' => __('Trusted by brands and institutions.'), 'text' => ''],
                ['type' => 'process', 'visible' => true, 'eyebrow' => __('How we work'), 'title' => __('From brief to opening night.'), 'text' => '', 'items' => $tx($c['process'], ['title', 'text'])],
                ['type' => 'articles', 'visible' => true, 'eyebrow' => __('Articles'), 'title' => __('Notes from the studio.'), 'text' => ''],
                ['type' => 'contact', 'visible' => true, 'eyebrow' => __('Get in touch'), 'title' => __('Have a venue or a brief in mind?'), 'text' => __('Tell us about the space, the audience and the date. We will come back with a concept and a rough budget.'), 'button' => __('Request a quote')],
            ],
        ];
    }

    public static function nav(): array
    {
        return ['items' => [
            ['type' => 'home', 'label' => __('Home'), 'icon' => 'home', 'visible' => true, 'children' => []],
            ['type' => 'heading', 'label' => __('Catalog'), 'visible' => true, 'children' => []],
            ['type' => 'sections', 'label' => '', 'visible' => true, 'children' => []],
            ['type' => 'heading', 'label' => __('Company'), 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'articles', 'label' => __('Articles'), 'icon' => 'news', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'inquiry', 'label' => __('Get In Touch'), 'icon' => 'mail', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'login', 'label' => __('Login'), 'icon' => 'login', 'visible' => true, 'children' => []],
        ]];
    }

    public static function contact(): array
    {
        return [
            'title' => __('Let’s plan your next experience.'),
            'lede' => __('Share the space, the audience and the date. We will get back to you with next steps.'),
            'steps' => [
                ['title' => __('We read your brief'), 'text' => __('Tell us what you have in mind.')],
                ['title' => __('We get in touch'), 'text' => __('To align on goals, venue and timeline.')],
                ['title' => __('Concept and quote'), 'text' => __('Scope and a budget range for your project.')],
            ],
            'success' => __('Thank you. Your details were saved and we will get back to you. Want a faster answer? Continue on WhatsApp.'),
        ];
    }

    public static function brand(): array
    {
        return [
            'logo_dark' => '', 'logo_light' => '', 'favicon' => '',
            'accent' => '#2563eb',
            'font_display' => 'DM Sans', 'font_body' => 'DM Sans',
            'footer' => [
                'blurb' => __(':tagline. Immersive media, interactive experiences and digital visualization since :year.', ['tagline' => __(config('holomoc.tagline')), 'year' => config('holomoc.founded')]),
                'note' => '',
            ],
            'socials' => [
                ['name' => 'Instagram', 'url' => 'https://www.instagram.com/holomoc/'],
                ['name' => 'YouTube', 'url' => 'https://www.youtube.com/@holomoc'],
                ['name' => 'TikTok', 'url' => 'https://www.tiktok.com/@hmc.id'],
                ['name' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/holomoc-indonesia/'],
            ],
            'seo' => ['title_suffix' => 'Holomoc', 'description' => __(config('holomoc.lede')), 'og_image' => ''],
        ];
    }
}
