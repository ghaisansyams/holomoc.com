<?php

namespace App\Support\Cms;

use App\Support\Icon;
use App\Support\Microsite;

/** Field specs for the admin editors (home, navigation, brand). Product microsites live in Microsite. */
class Schemas
{
    public const FONTS_DISPLAY = ['DM Sans' => 'DM Sans', 'Space Grotesk' => 'Space Grotesk', 'Sora' => 'Sora', 'Manrope' => 'Manrope', 'Outfit' => 'Outfit', 'Plus Jakarta Sans' => 'Plus Jakarta Sans', 'Instrument Sans' => 'Instrument Sans'];
    public const FONTS_BODY = ['DM Sans' => 'DM Sans', 'Inter' => 'Inter', 'Work Sans' => 'Work Sans', 'IBM Plex Sans' => 'IBM Plex Sans', 'Source Sans 3' => 'Source Sans 3'];

    public static function for(string $key): array
    {
        return match ($key) {
            'home' => self::home(),
            'nav' => [['k' => 'items', 't' => 'list', 'l' => 'Menu items', 'f' => '@nav', 'tk' => 'label', 'd' => ['type' => 'url', 'label' => 'New item', 'icon' => 'arrow-ur', 'ref' => '', 'href' => '/', 'visible' => true, 'children_auto' => true, 'children' => []]]],
            'brand' => self::brand(),
            'contact' => self::contact(),
            default => [],
        };
    }

    public static function navItem(): array
    {
        return [
            ['k' => 'type', 't' => 'select', 'l' => 'Type', 'o' => ['home' => 'Home', 'heading' => 'Group heading (no link)', 'sections' => 'All catalog sections (automatic)', 'section' => 'One section', 'category' => 'One category', 'product' => 'One product', 'page' => 'Site page', 'url' => 'Custom link']],
            ['k' => 'label', 't' => 'text', 'l' => 'Label', 'h' => 'Empty = use the real name of the section / category / product.'],
            ['k' => 'icon', 't' => 'icon', 'l' => 'Icon', 'hide' => ['type', ['heading', 'category', 'product']]],
            ['k' => 'ref', 't' => 'ref', 'l' => 'Points to', 'show' => ['type', ['section', 'category', 'product', 'page']]],
            ['k' => 'href', 't' => 'url', 'l' => 'Link', 'show' => ['type', ['url']]],
            ['k' => 'children_auto', 't' => 'toggle', 'l' => 'List its categories automatically', 'show' => ['type', ['section']]],
            ['k' => 'visible', 't' => 'toggle', 'l' => 'Visible'],
            ['k' => 'children', 't' => 'list', 'l' => 'Sub-items', 'f' => '@nav', 'tk' => 'label', 'max' => 20, 'd' => ['type' => 'url', 'label' => 'New item', 'icon' => 'arrow-ur', 'ref' => '', 'href' => '/', 'visible' => true, 'children_auto' => true, 'children' => []]],
        ];
    }

    public static function home(): array
    {
        $head = [['k' => 'eyebrow', 't' => 'text', 'l' => 'Eyebrow'], ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']];
        $icon = ['k' => 'icon', 't' => 'icon', 'l' => 'Icon'];
        $types = [
            'pillars' => ['label' => 'Entry cards', 'icon' => 'grid', 'fields' => [['k' => 'items', 't' => 'list', 'l' => 'Cards', 'tk' => 'title', 'max' => 8, 'f' => [$icon, ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text'], ['k' => 'href', 't' => 'url', 'l' => 'Link']], 'd' => ['icon' => 'grid', 'title' => '', 'text' => '', 'href' => '/']]]],
            'stats' => ['label' => 'Key numbers', 'icon' => 'chart', 'fields' => [['k' => 'items', 't' => 'list', 'l' => 'Numbers', 'tk' => 'label', 'max' => 6, 'f' => [['k' => 'value', 't' => 'text', 'l' => 'Value'], ['k' => 'suffix', 't' => 'text', 'l' => 'Suffix'], ['k' => 'label', 't' => 'text', 'l' => 'Label']], 'd' => ['value' => '', 'suffix' => '', 'label' => '']]]],
            'featured' => ['label' => 'Featured solutions', 'icon' => 'grid', 'fields' => array_merge($head, [['k' => 'products', 't' => 'products', 'l' => 'Products', 'h' => 'Leave empty to show products marked "Featured", then the newest.']])],
            'categories' => ['label' => 'Explore categories', 'icon' => 'grid', 'fields' => $head],
            'finder' => ['label' => 'Solution finder', 'icon' => 'compass', 'fields' => $head],
            'services' => ['label' => 'What we do', 'icon' => 'layers', 'fields' => array_merge($head, [['k' => 'items', 't' => 'list', 'l' => 'Services', 'tk' => 'title', 'max' => 12, 'f' => [$icon, ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']], 'd' => ['icon' => 'layers', 'title' => '', 'text' => '']]])],
            'projects' => ['label' => 'Featured projects / other works', 'icon' => 'film', 'fields' => array_merge($head, [['k' => 'products', 't' => 'products', 'l' => 'Products or projects', 'h' => 'Leave empty to show items from the "Other Works" section.']])],
            'clients' => ['label' => 'Clients', 'icon' => 'users', 'fields' => $head],
            'process' => ['label' => 'How we work', 'icon' => 'compass', 'fields' => array_merge($head, [['k' => 'items', 't' => 'list', 'l' => 'Steps', 'tk' => 'title', 'max' => 8, 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']], 'd' => ['title' => '', 'text' => '']]])],
            'articles' => ['label' => 'Articles', 'icon' => 'news', 'fields' => $head],
            'contact' => ['label' => 'Contact / inquiry', 'icon' => 'mail', 'fields' => array_merge($head, [['k' => 'button', 't' => 'text', 'l' => 'Button label']])],
        ];
        return [
            ['k' => 'hero', 't' => 'group', 'l' => 'Hero', 'f' => [
                ['k' => 'eyebrow', 't' => 'text', 'l' => 'Eyebrow'],
                ['k' => 'title', 't' => 'text', 'l' => 'Headline', 'h' => 'Wrap a word in {braces} to give it the gradient accent.'],
                ['k' => 'lede', 't' => 'textarea', 'l' => 'Description'],
                ['k' => 'image', 't' => 'media', 'l' => 'Hero image', 'h' => 'Empty = generated artwork.'],
                ['k' => 'video_url', 't' => 'url', 'l' => 'Hero video (MP4 / WebM URL)', 'h' => 'Optional. Plays muted behind the headline.'],
                ['k' => 'cta_primary', 't' => 'group', 'l' => 'Primary button', 'f' => [['k' => 'label', 't' => 'text', 'l' => 'Label'], ['k' => 'href', 't' => 'url', 'l' => 'Link']]],
                ['k' => 'cta_secondary', 't' => 'group', 'l' => 'Secondary button', 'f' => [['k' => 'label', 't' => 'text', 'l' => 'Label'], ['k' => 'href', 't' => 'url', 'l' => 'Link']]],
                ['k' => 'chips', 't' => 'lines', 'l' => 'Small tags under the buttons', 'h' => 'One per line.'],
            ]],
            ['k' => 'blocks', 't' => 'blocks', 'l' => 'Homepage sections', 'on' => 'visible', 'fixed' => true, 'types' => $types, 'common' => []],
        ];
    }

    public static function contact(): array
    {
        return [
            ['k' => 'title', 't' => 'text', 'l' => 'Headline'],
            ['k' => 'lede', 't' => 'textarea', 'l' => 'Intro text'],
            ['k' => 'steps', 't' => 'list', 'l' => 'What happens next', 'tk' => 'title', 'max' => 6, 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']], 'd' => ['title' => '', 'text' => '']],
            ['k' => 'success', 't' => 'textarea', 'l' => 'Message after the form is sent'],
        ];
    }

    public static function brand(): array
    {
        return [
            ['k' => 'logo_dark', 't' => 'media', 'l' => 'Logo (for dark theme)', 'h' => 'Light-coloured logo. Empty = built-in Holomoc logo.'],
            ['k' => 'logo_light', 't' => 'media', 'l' => 'Logo (for light theme)', 'h' => 'Dark-coloured logo. Empty = built-in Holomoc logo.'],
            ['k' => 'favicon', 't' => 'media', 'l' => 'Favicon', 'h' => 'Square PNG, at least 64 x 64.'],
            ['k' => 'accent', 't' => 'color', 'l' => 'Brand accent colour', 'h' => 'Buttons, links, highlights. Products and sections can override it.'],
            ['k' => 'font_display', 't' => 'select', 'l' => 'Headline font', 'o' => self::FONTS_DISPLAY],
            ['k' => 'font_body', 't' => 'select', 'l' => 'Body font', 'o' => self::FONTS_BODY],
            ['k' => 'footer', 't' => 'group', 'l' => 'Footer', 'f' => [['k' => 'blurb', 't' => 'textarea', 'l' => 'Footer text'], ['k' => 'note', 't' => 'text', 'l' => 'Small print']]],
            ['k' => 'socials', 't' => 'list', 'l' => 'Social media links', 'tk' => 'name', 'max' => 10, 'f' => [['k' => 'name', 't' => 'text', 'l' => 'Name (e.g. Instagram)'], ['k' => 'url', 't' => 'url', 'l' => 'URL']], 'd' => ['name' => '', 'url' => 'https://']],
            ['k' => 'seo', 't' => 'group', 'l' => 'SEO defaults', 'f' => [['k' => 'title_suffix', 't' => 'text', 'l' => 'Title suffix', 'h' => 'Added after every page title.'], ['k' => 'description', 't' => 'textarea', 'l' => 'Default meta description'], ['k' => 'og_image', 't' => 'media', 'l' => 'Default share image']]],
        ];
    }

    /** Select options for navigation "Points to" fields. */
    public static function navRefs(): array
    {
        $secs = \App\Models\Section::with('categories')->orderBy('order')->get();
        $refs = ['section' => [], 'category' => [], 'product' => [], 'page' => \App\Support\Nav::PAGES];
        foreach ($secs as $s) {
            $refs['section'][$s->slug] = $s->name;
            foreach ($s->categories as $c) $refs['category'][$s->slug . '/' . $c->slug] = $s->name . ' / ' . $c->name;
        }
        foreach (\App\Models\Product::with('category.section')->where('status', 1)->orderBy('name')->get() as $p) {
            if ($p->category?->section) $refs['product'][$p->category->section->slug . '/' . $p->category->slug . '/' . $p->slug] = $p->name;
        }
        return $refs;
    }
}
