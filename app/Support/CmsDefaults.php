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
            'portfolio' => self::portfolio(),
            'clients' => self::clients(),
            'pages' => self::pages(),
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
                ['type' => 'pillars', 'visible' => false, 'eyebrow' => '', 'title' => '', 'text' => '', 'items' => array_map(fn ($p) => ['title' => __($p['title']), 'text' => __($p['text']), 'icon' => $p['icon'], 'href' => '/' . $p['href']], $c['pillars'])],
                ['type' => 'whatwedo', 'visible' => true, 'eyebrow' => __('What we do'), 'title' => __('From idea to installation. And everything behind it.'), 'text' => '', 'button' => __('Our services')],
                ['type' => 'finder', 'visible' => true, 'eyebrow' => __('What We Offer'), 'title' => __('Tell us the goal. We will shortlist the fit.'), 'text' => ''],
                ['type' => 'portfolio', 'visible' => true, 'title' => __('What we have delivered'), 'text' => __('Selected works, from planetarium domes to airport wayfinding.')],
                ['type' => 'stats', 'visible' => true, 'eyebrow' => __('Industry we worked'), 'title' => __('Where we create impact'), 'text' => '', 'items' => $tx($c['stats'], ['label', 'suffix'])],
                ['type' => 'impact', 'visible' => true, 'eyebrow' => '', 'title' => '', 'text' => '', 'items' => [
                    ['icon' => 'building', 'title' => __('Government'), 'text' => __('Public venues, institutions and infrastructure.'), 'image' => '/revamp/portfolio/planetarium-dome.jpg',
                     'detail' => __('Immersive media for public venues and infrastructure. We built a projection dome and its content for Planetarium Jakarta, and flight information and wayfinding screens for Angkasa Pura II.')],
                    ['icon' => 'tag', 'title' => __('UMKM'), 'text' => __('Small and medium businesses, from a booth to a shop.'), 'image' => '/revamp/portfolio/brand-activation.jpg',
                     'detail' => __('Immersive media that fits a booth, a shop or a small event: 3D product models and configurators, interactive kiosks and custom made activation games that give visitors a reason to stop and play.')],
                    ['icon' => 'users', 'title' => __('Corporate'), 'text' => __('Brands, launches, showrooms and customer experience.'), 'image' => '/revamp/portfolio/car-projection.jpg',
                     'detail' => __('Launch events, showrooms and customer experience rooms for brands such as Mercedes Benz, KIA, IBM and Nestle, from projection mapping on cars and stages to AI agents that answer customers.')],
                ]],
                ['type' => 'services', 'visible' => false, 'eyebrow' => __('What we do'), 'title' => __('One integrator for the whole experience.'), 'text' => \Illuminate\Support\Str::limit(__($c['about']), 235), 'items' => $tx($c['services'], ['title', 'text'])],
                ['type' => 'integration', 'visible' => false, 'eyebrow' => __('Our approach'), 'title' => __('How we bring technologies together.'), 'text' => '',
                    'top' => [['icon' => 'chat', 'title' => __('AI')], ['icon' => 'cube', 'title' => __('Creative Technology')], ['icon' => 'film', 'title' => __('Multimedia')]],
                    'result' => __('Integration'),
                    'bottom' => [['icon' => 'layers', 'title' => __('Software')], ['icon' => 'cpu', 'title' => __('Hardware')], ['icon' => 'sliders', 'title' => __('Engineering')]]],
                ['type' => 'projects', 'visible' => false, 'eyebrow' => __('Featured projects'), 'title' => __('Other works from the studio.'), 'text' => '', 'products' => []],
                ['type' => 'clients', 'visible' => true, 'eyebrow' => __('Our clients'), 'title' => __('Trusted by brands and institutions.'), 'text' => ''],
                ['type' => 'process', 'visible' => true, 'eyebrow' => __('How we work'), 'title' => __('From concept to implementation.'), 'text' => '', 'items' => $tx($c['process'], ['title', 'text'])],
                ['type' => 'articles', 'visible' => false, 'eyebrow' => __('Articles'), 'title' => __('Notes from the studio.'), 'text' => ''],
                ['type' => 'contact', 'visible' => true, 'eyebrow' => __('Get in touch'), 'title' => __('Have a venue or a brief in mind?'), 'text' => __('Tell us about the space, the audience and the date. We will come back with a concept and a rough budget.'), 'button' => __('Request a quote'), 'video_url' => '', 'slides' => [
                    ['image' => '/revamp/portfolio/stage-mapping.jpg', 'caption' => __('Interactive exhibition')],
                    ['image' => '/revamp/portfolio/planetarium-dome.jpg', 'caption' => __('Planetarium Jakarta')],
                    ['image' => '/revamp/portfolio/car-projection.jpg', 'caption' => __('Mercedes Benz')],
                    ['image' => '/revamp/portfolio/wayfinding.jpg', 'caption' => __('Angkasa Pura II')],
                    ['image' => '/revamp/portfolio/exhibition.jpg', 'caption' => __('Tropenmuseum Netherlands')],
                    ['image' => '/revamp/portfolio/driving-simulator.jpg', 'caption' => __('Driving simulator at GIIAS')],
                ]],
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
     * Company text comes from the brochure. Journey years 2011 to 2023, vision, mission, team and future initiatives are samples.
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
            'since_from' => (string) $year,
            'since_to' => __('Until now'),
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
            'vm_heading' => __('Where we are headed.'),
            'vision' => __('To be the technology integrator people think of first when a space needs to come alive.'),
            'mission' => __('Listen to the space and the audience. Design experiences that are useful and memorable. Build them to last.'),
            'team_title' => __('Our Team'),
            'team_intro' => __('We are proud of the people behind Holomoc.'),
            'team' => array_map(fn ($n) => ['image' => '', 'name' => $n, 'quote' => __('Write a short motto here.')], ['Chandra Kirana', 'Azem', 'Aldefa Athallah', 'Nizam Malvino', 'Nadya', 'Pak Boy']),
            'future_title' => __('Our Future Initiatives'),
            'future' => array_map(fn ($i) => ['image' => "/revamp/future/{$i}.jpg", 'title' => __('Initiative') . ' 0' . $i, 'text' => $lorem], range(1, 6)),
        ];
    }

    /**
     * Portfolio: the "Our Best Works" list of the Holomoc brochure. The first three are shown on the homepage.
     * Only the planetarium photo is of the project itself; the other pictures are brochure illustrations and say so.
     */
    /** Our Clients page: headline, numbers, the logo wall (also shown on the homepage) and the closing call out. */
    public static function clients(): array
    {
        $c = config('holomoc');

        return [
            'eyebrow' => __('Our clients'),
            'title' => __('Brands and institutions we build for.'),
            'lede' => __('From national museums to banks and automotive brands, Holomoc has delivered immersive installations, displays and interactive experiences since :year.', ['year' => $c['founded']]),
            'stats' => array_map(fn ($r) => ['value' => $r['value'], 'suffix' => __($r['suffix']), 'label' => __($r['label'])], $c['stats']),
            'items' => array_map(fn ($l) => ['image' => '/revamp/clients/' . $l[0] . '.png', 'name' => $l[1]], $c['clients']),
            'cta_title' => __('Join the list.'),
            'cta_text' => __('Tell us what you want people to feel when they walk in. We will take it from there.'),
        ];
    }

    /** Headlines of the All products and Articles pages, plus the call out under All products. */
    public static function pages(): array
    {
        return [
            'products_eyebrow' => __('Catalog'),
            'products_title' => __('All products'),
            'products_lede' => __('Every solution from every category, in one place. Filter by section or search by name.'),
            'products_cta_title' => __('Need something that is not on the shelf?'),
            'products_cta_text' => __('Every installation here started as a custom brief. Share yours and we will scope it.'),
            'articles_eyebrow' => __('Articles'),
            'articles_title' => __('Notes from the studio.'),
            'articles_lede' => __('Stories, explainers and behind the scenes looks at immersive media, AI and interactive experiences.'),
        ];
    }

    public static function portfolio(): array
    {
        $work = fn (string $tag, string $title, string $client, string $text, string $image, bool $illustration = true) => [
            'tag' => __($tag), 'title' => __($title), 'client' => $client, 'text' => __($text),
            'image' => '/revamp/portfolio/' . $image, 'illustration' => $illustration,
        ];

        return [
            'title' => __('Portfolio'),
            'lede' => __('Selected works from Holomoc, from planetarium domes to airport wayfinding.'),
            'items' => [
                $work('Projection Mapping', 'Planetarium Dome Projection & Content', 'Planetarium Jakarta', 'Dome projection and the content shown on it, for Planetarium Jakarta.', 'planetarium-dome.jpg', false),
                $work('Wayfinding', 'Airport FIDS & Wayfinding', 'Angkasa Pura II', 'Flight information displays and wayfinding at Soekarno Hatta International Airport.', 'wayfinding.jpg'),
                $work('Interactive', 'Customer Experience Interactive Room', 'Nestle', 'An interactive room built around the customer experience.', 'interactive-room.jpg'),
                $work('Projection Mapping', 'Virtual DJ Gear & Car Projection Mapping', 'Mercedes Benz', 'Virtual DJ gear and projection mapping on a car.', 'car-projection.jpg'),
                $work('Projection Mapping', 'All New Kia Picanto Car Projection Mapping', 'KIA', 'Projection mapping on the all new Kia Picanto.', 'car-wall.jpg'),
                $work('Stage Mapping', 'Stage Mapping at IBM Launch Event', 'IBM', 'Mapped visuals on stage for an IBM launch event.', 'stage-mapping.jpg'),
                $work('Brand Activation', 'Animation & Projection Mapping for Brand Activation', 'Aqua', 'Animation and projection mapping for a brand activation.', 'brand-activation.jpg'),
                $work('Exhibition', 'Interactive Exhibition Installation', 'Tropenmuseum Netherlands', 'An interactive installation for a museum exhibition.', 'exhibition.jpg'),
                $work('Simulator', 'Driving Simulator at GIIAS', 'Daihatsu & Honda', 'A driving simulator experience for visitors of the GIIAS motor show.', 'driving-simulator.jpg'),
            ],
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
