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
            'about' => self::about(),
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
                'eyebrow' => '',
                'title' => __('Immersive {AI} Integrator'),
                'lede' => __('Integrating AI into everyday experiences to solve real-world challenges and create smarter, more autonomous, and efficient solutions.'),
                'images' => [],
                'image' => '',
                'video_url' => '',
                'cta_primary' => ['label' => __('Explore the catalog'), 'href' => '#catalog'],
                'cta_secondary' => ['label' => __('Download brochure'), 'href' => '/brochure/HOLOMOC_BROCHURE.pdf'],
                'chips' => [],
            ],
            'blocks' => [
                ['type' => 'pillars', 'visible' => true, 'eyebrow' => '', 'title' => '', 'text' => '', 'items' => array_map(fn ($p) => ['title' => __($p['title']), 'text' => __($p['text']), 'icon' => $p['icon'], 'href' => '/' . $p['href']], $c['pillars'])],
                ['type' => 'stats', 'visible' => true, 'items' => $tx($c['stats'], ['label', 'suffix'])],
                ['type' => 'featured', 'visible' => true, 'eyebrow' => __('Featured solutions'), 'title' => __('Ready to deploy products, each with its own microsite.'), 'text' => __('Open any solution to see how it works, what it needs and how to start, then add it to your shortlist.'), 'products' => []],
                ['type' => 'categories', 'visible' => true, 'eyebrow' => __('Browse the catalog'), 'title' => __('Five ways to start.'), 'text' => ''],
                ['type' => 'finder', 'visible' => true, 'eyebrow' => __('Solution finder'), 'title' => __('Tell us the goal. We will shortlist the fit.'), 'text' => ''],
                ['type' => 'services', 'visible' => true, 'eyebrow' => __('What we do'), 'title' => __('One integrator for the whole experience.'), 'text' => \Illuminate\Support\Str::limit(__($c['about']), 235), 'items' => $tx($c['services'], ['title', 'text'])],
                ['type' => 'projects', 'visible' => false, 'eyebrow' => __('Featured projects'), 'title' => __('Other works from the studio.'), 'text' => '', 'products' => []],
                ['type' => 'clients', 'visible' => true, 'eyebrow' => __('Our clients'), 'title' => __('Trusted by brands and institutions.'), 'text' => ''],
                ['type' => 'process', 'visible' => true, 'eyebrow' => __('How we work'), 'title' => __('From brief to opening night.'), 'text' => '', 'items' => $tx($c['process'], ['title', 'text'])],
                ['type' => 'articles', 'visible' => false, 'eyebrow' => __('Articles'), 'title' => __('Notes from the studio.'), 'text' => ''],
                ['type' => 'contact', 'visible' => true, 'eyebrow' => __('Get in touch'), 'title' => __('Have a venue or a brief in mind?'), 'text' => __('Tell us about the space, the audience and the date. We will come back with a concept and a rough budget.'), 'button' => __('Request a quote')],
            ],
        ];
    }

    public static function nav(): array
    {
        return ['items' => [
            ['type' => 'home', 'label' => __('Home'), 'icon' => 'home', 'visible' => true, 'children' => []],
            ['type' => 'heading', 'label' => __('Catalog'), 'visible' => true, 'children' => []],
            ...array_map(fn ($s) => ['type' => 'section', 'ref' => $s, 'label' => '', 'icon' => Icon::forSection($s), 'visible' => !in_array($s, ['interactive-media', 'other-works'], true), 'children_auto' => true, 'children' => []],
                ['ai-solutions', 'projection-mapping', 'display-content', 'interactive-media', 'other-works']),
            // sections added later appear here by themselves
            ['type' => 'sections', 'label' => '', 'visible' => true, 'children' => []],
            ['type' => 'heading', 'label' => __('Company'), 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'about', 'label' => __('About Us'), 'icon' => 'users', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'articles', 'label' => __('Articles'), 'icon' => 'news', 'visible' => false, 'children' => []],
            ['type' => 'page', 'ref' => 'login', 'label' => __('Login'), 'icon' => 'login', 'visible' => true, 'children' => []],
        ]];
    }

    /**
     * About Us page: About Us, What we are, Our Journey, Vision & Mission, Our Team, Our Future Initiatives.
     * Company text comes from the brochure, Hololabs from hololabs.id. Journey years 2011 to 2023, vision, mission and team are samples.
     */
    public static function about(): array
    {
        $year = (int) config('holomoc.founded');
        $cat = fn (string $icon, string $title, string $text) => ['icon' => $icon, 'title' => __($title), 'text' => __($text)];
        $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.';
        $stop = fn (int $y, string $title, string $text) => ['year' => (string) $y, 'image' => "/revamp/journey/{$y}.jpg", 'title' => $title, 'text' => $text];

        return [
            'eyebrow' => __('About Us'),
            'title' => __('Technology Integrator since :year.', ['year' => $year]),
            'lede' => __('We turn physical spaces into immersive living environments, from the first concept to the working system.'),
            'image' => '/revamp/hero/hero-showroom.jpg',
            'facts' => [
                ['title' => (string) $year, 'text' => __('Founded')],
                ['title' => 'Jakarta', 'text' => __('Our studio')],
                ['title' => '6', 'text' => __('Areas of work')],
            ],
            'what_title' => __('What we are'),
            'statement' => __('Holomoc is an immersive technology integrator. We design immersive media experiences that turn physical spaces into living environments.'),
            'story' => __('Our work blends technology, creativity and human interaction: projection mapping, interactive systems, holographic displays and spatial media that capture attention and communicate meaning.')
                . "\n\n" . __('From concept and creative development to system design, implementation and revitalization, we deliver end to end solutions tailored to brands, institutions and public spaces.'),
            'founder' => 'Chandra Kirana',
            'categories' => [
                $cat('gamepad', 'Event & Activation', 'Interactive, game based experiences that drive engagement, participation and brand recall.'),
                $cat('touch', 'Interactive Display', 'Digital display solutions for clear communication, intuitive guidance and engaging spaces.'),
                $cat('projector', 'Projection', 'Immersive large scale projections that captivate audiences and enhance storytelling.'),
                $cat('cube', '3D & Hologram', '3D and holographic experiences that bring digital content to life in physical space.'),
                $cat('headset', 'Virtual Reality Solutions', 'Immersive digital experiences with interaction in virtual and augmented environments.'),
                $cat('chat', 'AI Solutions', 'Conversational AI systems that enhance interaction, personalization and automation.'),
            ],
            'journey_title' => __('Our Journey'),
            'journey' => [
                $stop($year, __('Holomoc begins'), __('Holomoc is founded by Chandra Kirana as a creative technology company.')),
                $stop($year + 4, __('Next chapter'), $lorem),
                $stop($year + 8, __('Next chapter'), $lorem),
                $stop($year + 12, __('Next chapter'), $lorem),
                $stop($year + 16, __('Next chapter'), $lorem),
                $stop($year + 20, __('A new vision and Hololabs'), __('Next year: a new vision for Holomoc, together with Hololabs.')),
            ],
            'vm_title' => __('Vision & Mission'),
            'vision' => __('To be the technology integrator people think of first when a space needs to come alive.'),
            'mission' => __('Listen to the space and the audience. Design experiences that are useful and memorable. Build them to last.'),
            'team_title' => __('Our Team'),
            'team_intro' => __('We are proud of the people behind Holomoc.'),
            'team' => array_map(fn ($n) => ['image' => '', 'name' => $n], ['Chandra Kirana', 'Azem', 'Aldefa Athallah', 'Nizam Malvino', 'Nadya', 'Pak Boy']),
            'future_title' => __('Our Future Initiatives'),
            'lab_name' => 'Hololabs',
            'lab_text' => __('A space to experience the technology itself: shows with seat and food packages that can be booked online.'),
            'lab_image' => '/revamp/journey/hololabs.jpg',
            'lab_url' => 'https://hololabs.id',
            'lab_items' => ['Video Projection Mapping', 'Metahuman AI Assistant', 'AI Command Center', 'Holo-Zero', 'Holo-Medis', '3D Printing', 'Interactive DJ Visual Performance'],
        ];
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
