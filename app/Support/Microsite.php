<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Str;

/**
 * Product microsites are an ordered list of typed blocks. Each product owns its list,
 * so two products can tell different stories with different sections.
 * Field specs (k = key, t = type, l = label) are shared with the admin builder.
 */
class Microsite
{
    public const LOREM = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.';

    public static function layouts(): array
    {
        return [
            'hero' => ['stack' => 'Text left, image right', 'overlay' => 'Image behind text', 'split' => 'Text left, image right (wider text)'],
            'story' => ['default' => 'Text then steps', 'split' => 'Image beside text'],
            'features' => ['grid3' => 'Three columns', 'grid2' => 'Two columns', 'list' => 'Numbered list'],
            'usecases' => ['grid2' => 'Two columns', 'grid3' => 'Three columns'],
            'gallery' => ['grid' => 'Grid', 'mosaic' => 'Mosaic', 'carousel' => 'Scrolling strip'],
        ];
    }

    public static function backgrounds(): array
    {
        return ['default' => 'Page background', 'surface' => 'Raised surface', 'accent' => 'Accent tint', 'dark' => 'Always dark', 'image' => 'Image'];
    }

    public static function animations(): array
    {
        return ['rise' => 'Fade up', 'fade' => 'Fade in', 'mask' => 'Image mask reveal', 'none' => 'None'];
    }

    /** Fields every block shares. */
    public static function common(): array
    {
        return [
            ['k' => 'nav_label', 't' => 'text', 'l' => 'Navigation label', 'h' => 'Shown in the side / top section navigation. Leave empty to hide this section from it.'],
            ['k' => 'bg', 't' => 'select', 'l' => 'Background', 'o' => self::backgrounds()],
            ['k' => 'bg_image', 't' => 'media', 'l' => 'Background image', 'h' => 'Used when background is "Image".', 'show' => ['bg', 'image']],
            ['k' => 'accent', 't' => 'color', 'l' => 'Accent colour', 'h' => 'Overrides the product accent for this section only. Empty = inherit.'],
            ['k' => 'animation', 't' => 'select', 'l' => 'Scroll animation', 'o' => self::animations()],
            ['k' => 'title_style', 't' => 'select', 'l' => 'Headline style', 'o' => ['default' => 'Default', 'display' => 'Large display', 'mono' => 'Mono caps']],
        ];
    }

    public static function types(): array
    {
        $title = ['k' => 'title', 't' => 'text', 'l' => 'Headline'];
        $lede = ['k' => 'lede', 't' => 'textarea', 'l' => 'Intro text'];
        return [
            'hero' => ['label' => 'Hero', 'icon' => 'film', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['hero']],
                ['k' => 'title', 't' => 'text', 'l' => 'Headline', 'h' => 'Empty = product name.'],
                ['k' => 'tagline', 't' => 'text', 'l' => 'Hook / tagline'],
                ['k' => 'text', 't' => 'textarea', 'l' => 'Supporting text', 'h' => 'Empty = product summary.'],
                ['k' => 'hook', 't' => 'text', 'l' => 'Second hook (left column)', 'h' => 'A short punchy line under the supporting text. Empty = placeholder text.'],
                ['k' => 'points', 't' => 'lines', 'l' => 'Quick points (left column)', 'h' => 'One per line, shown as a checklist. Empty = placeholder points.'],
                ['k' => 'cta_label', 't' => 'text', 'l' => 'Button label'],
                ['k' => 'image', 't' => 'media', 'l' => 'Key visual', 'h' => 'Empty = first product image.'],
                ['k' => 'video_url', 't' => 'url', 'l' => 'Video (YouTube / Vimeo / MP4)', 'h' => 'Optional. Adds a play button on the key visual.'],
                ['k' => 'highlights', 't' => 'list', 'l' => 'Key facts', 'max' => 4, 'tk' => 'value', 'f' => [['k' => 'value', 't' => 'text', 'l' => 'Value'], ['k' => 'label', 't' => 'text', 'l' => 'Label']], 'd' => ['value' => '', 'label' => '']],
                ['k' => 'badges', 't' => 'lines', 'l' => 'Badges', 'h' => 'One per line.'],
            ]],
            'story' => ['label' => 'Concept & workflow', 'icon' => 'compass', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['story']],
                $title, $lede,
                ['k' => 'body', 't' => 'html', 'l' => 'Body text'],
                ['k' => 'image', 't' => 'media', 'l' => 'Image'],
                ['k' => 'steps', 't' => 'list', 'l' => 'Workflow steps', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Step'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description']], 'd' => ['title' => '', 'text' => '']],
            ]],
            'features' => ['label' => 'Features', 'icon' => 'layers', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['features']],
                $title, $lede,
                ['k' => 'items', 't' => 'list', 'l' => 'Features', 'tk' => 'title', 'f' => [['k' => 'icon', 't' => 'icon', 'l' => 'Icon'], ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description']], 'd' => ['icon' => 'check', 'title' => '', 'text' => '']],
            ]],
            'specs' => ['label' => 'Tech & spec', 'icon' => 'cpu', 'fields' => [
                $title, $lede,
                ['k' => 'groups', 't' => 'list', 'l' => 'Spec groups', 'tk' => 'group', 'f' => [['k' => 'group', 't' => 'text', 'l' => 'Group name'], ['k' => 'rows', 't' => 'list', 'l' => 'Rows', 'tk' => 'label', 'f' => [['k' => 'label', 't' => 'text', 'l' => 'Label'], ['k' => 'value', 't' => 'text', 'l' => 'Value']], 'd' => ['label' => '', 'value' => '']]], 'd' => ['group' => 'Specification', 'rows' => []]],
            ]],
            'usecases' => ['label' => 'Applications & use cases', 'icon' => 'compass', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['usecases']],
                $title, $lede,
                ['k' => 'items', 't' => 'list', 'l' => 'Use cases', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'tag', 't' => 'text', 'l' => 'Tag (venue / audience)'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description'], ['k' => 'extra', 't' => 'textarea', 'l' => 'Extra text', 'h' => 'Second paragraph beside the image. Empty = placeholder text.'], ['k' => 'image', 't' => 'media', 'l' => 'Image']], 'd' => ['title' => '', 'tag' => '', 'text' => '', 'extra' => '', 'image' => '']],
            ]],
            'options' => ['label' => 'Custom & config', 'icon' => 'sliders', 'fields' => [
                $title, $lede,
                ['k' => 'options', 't' => 'list', 'l' => 'Options', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description'], ['k' => 'choices', 't' => 'lines', 'l' => 'Choices', 'h' => 'One per line. Visitors can tick these and they travel with the quote request.']], 'd' => ['title' => '', 'text' => '', 'choices' => []]],
            ]],
            'requirements' => ['label' => 'Project requirements', 'icon' => 'building', 'fields' => [
                $title, $lede,
                ['k' => 'items', 't' => 'list', 'l' => 'Requirement groups', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'rows', 't' => 'lines', 'l' => 'Items', 'h' => 'One per line.']], 'd' => ['title' => '', 'rows' => []]],
                ['k' => 'timeline', 't' => 'list', 'l' => 'Typical timeline', 'tk' => 'phase', 'f' => [['k' => 'phase', 't' => 'text', 'l' => 'Phase'], ['k' => 'duration', 't' => 'text', 'l' => 'Duration']], 'd' => ['phase' => '', 'duration' => '']],
            ]],
            'pricing' => ['label' => 'Pricing & engagement', 'icon' => 'tag', 'fields' => [
                $title, $lede,
                ['k' => 'tiers', 't' => 'list', 'l' => 'Packages', 'tk' => 'name', 'f' => [['k' => 'name', 't' => 'text', 'l' => 'Name'], ['k' => 'price', 't' => 'text', 'l' => 'Price text', 'h' => 'e.g. "Rp 25 jt" or "On request".'], ['k' => 'unit', 't' => 'text', 'l' => 'Unit'], ['k' => 'desc', 't' => 'textarea', 'l' => 'Description'], ['k' => 'features', 't' => 'lines', 'l' => 'Includes', 'h' => 'One per line.'], ['k' => 'highlight', 't' => 'toggle', 'l' => 'Highlight this package']], 'd' => ['name' => '', 'price' => 'On request', 'unit' => '', 'desc' => '', 'features' => [], 'highlight' => false]],
                ['k' => 'note', 't' => 'text', 'l' => 'Footnote'],
            ]],
            'faq' => ['label' => 'FAQ', 'icon' => 'news', 'fields' => [
                $title,
                ['k' => 'items', 't' => 'list', 'l' => 'Questions', 'tk' => 'q', 'f' => [['k' => 'q', 't' => 'text', 'l' => 'Question'], ['k' => 'a', 't' => 'textarea', 'l' => 'Answer']], 'd' => ['q' => '', 'a' => '']],
            ]],
            'gallery' => ['label' => 'Gallery', 'icon' => 'film', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['gallery']],
                $title, $lede,
                ['k' => 'extra', 't' => 'textarea', 'l' => 'Extra text (left column)', 'h' => 'Shown beside the images. Empty = placeholder text.'],
                ['k' => 'items', 't' => 'list', 'l' => 'Images', 'tk' => 'caption', 'f' => [['k' => 'image', 't' => 'media', 'l' => 'Image'], ['k' => 'caption', 't' => 'text', 'l' => 'Caption']], 'd' => ['image' => '', 'caption' => '']],
                ['k' => 'video_url', 't' => 'url', 'l' => 'Video (YouTube / Vimeo / MP4)'],
            ]],
            'text' => ['label' => 'Free text', 'icon' => 'news', 'fields' => [
                $title,
                ['k' => 'body', 't' => 'html', 'l' => 'Body text'],
                ['k' => 'image', 't' => 'media', 'l' => 'Image'],
            ]],
            'related' => ['label' => 'Related solutions', 'icon' => 'grid', 'fields' => [
                $title,
                ['k' => 'mode', 't' => 'select', 'l' => 'Selection', 'o' => ['auto' => 'Automatic (same section)', 'manual' => 'Pick manually']],
                ['k' => 'products', 't' => 'products', 'l' => 'Products', 'show' => ['mode', 'manual']],
            ]],
            'cta' => ['label' => 'Call to action', 'icon' => 'mail', 'fields' => [
                $title,
                ['k' => 'text', 't' => 'textarea', 'l' => 'Text'],
                ['k' => 'button', 't' => 'text', 'l' => 'Button label'],
                ['k' => 'href', 't' => 'url', 'l' => 'Button link', 'h' => 'Empty = inquiry form for this product.'],
            ]],
        ];
    }

    /** Client-side payload for the builder. */
    public static function schema(): array
    {
        return ['common' => self::common(), 'types' => self::types()];
    }

    public static function newBlock(string $type): array
    {
        $b = ['id' => 'b' . Str::lower(Str::random(6)), 'type' => $type, 'enabled' => true, 'nav_label' => self::types()[$type]['label'] ?? '', 'bg' => 'default', 'accent' => '', 'animation' => 'rise', 'title_style' => 'default'];
        foreach (self::types()[$type]['fields'] ?? [] as $f) {
            $b[$f['k']] ??= match ($f['t']) { 'list', 'lines', 'products' => [], 'toggle' => false, default => ($f['o'] ?? null) ? array_key_first($f['o']) : '' };
        }
        return $b;
    }

    /** Blocks + accent for a product in one language (default: the visitor's). */
    public static function forProduct(Product $p, bool $draft = false, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $data = $draft ? ($p->microsite_draft ?? $p->microsite) : $p->microsite;
        $blocks = null;
        if (is_array($data)) {
            if ($locale !== 'en') $blocks = $data['locales'][$locale]['blocks'] ?? null;
            $blocks ??= $data['blocks'] ?? null;
        }
        $blocks ??= \App\Support\Cms::withLocale($locale, fn () => self::defaults($p));
        return ['blocks' => array_values($blocks), 'accent' => $p->accent];
    }

    /**
     * Default template follows the client's "Product Page" outline:
     * hero, concept & workflow, features, tech & spec, use cases, custom & config,
     * requirements, pricing, FAQ, related + CTA. Real copy comes from the product record;
     * everything else is placeholder text the client is expected to replace.
     */
    public static function defaults(Product $p): array
    {
        [$lead, $uses] = self::splitDescription($p->description);
        $L = self::LOREM;
        $img = $p->images->first()?->image;
        $gallery = $p->images->map(fn ($i) => ['image' => $i->image, 'caption' => ''])->values()->all();
        $dummy = ['placeholder' => true];
        $tbc = __('Value to be confirmed');

        // The ten sections of the client's "Product Page" outline, in the client's order.
        // Real copy comes from the product record; everything marked placeholder is dummy text for the client to replace.
        $blocks = [
            // 1. Hero / Front Page Hook
            array_merge(self::newBlock('hero'), ['nav_label' => __('Hero'), 'layout' => 'stack', 'tagline' => $p->tagline ?? '', 'cta_label' => 'Request a quote', 'image' => $img ?? '']),
            // 2. Concept & Workflow
            array_merge(self::newBlock('story'), ['nav_label' => __('Concept & Workflow'), 'title' => __('How it works'), 'lede' => '', 'body' => $lead ?: '<p>' . $L . '</p>', 'steps' => [
                ['title' => __('Brief and survey'), 'text' => $L],
                ['title' => __('Design and content'), 'text' => $L],
                ['title' => __('Build and install'), 'text' => $L],
                ['title' => __('Launch and support'), 'text' => $L],
            ], 'placeholder' => true]),
            // 3. Feature & Capabilities
            array_merge(self::newBlock('features'), $dummy, ['nav_label' => __('Feature & Capabilities'), 'title' => __('Feature and capabilities'), 'layout' => 'grid3', 'items' => array_map(
                fn ($i) => ['icon' => ['layers', 'cpu', 'wifi', 'shield', 'chart', 'cube'][$i], 'title' => __('Feature :n', ['n' => $i + 1]), 'text' => $L],
                range(0, 5)
            )]),
            // 4. Tech & Spec
            array_merge(self::newBlock('specs'), $dummy, ['nav_label' => __('Tech & Spec'), 'title' => __('Technical specification'), 'lede' => $L, 'groups' => [
                ['group' => __('Hardware'), 'rows' => [['label' => __('Specification one'), 'value' => $tbc], ['label' => __('Specification two'), 'value' => $tbc], ['label' => __('Specification three'), 'value' => $tbc]]],
                ['group' => __('Software'), 'rows' => [['label' => __('Specification one'), 'value' => $tbc], ['label' => __('Specification two'), 'value' => $tbc], ['label' => __('Specification three'), 'value' => $tbc]]],
                ['group' => __('Service'), 'rows' => [['label' => __('Specification one'), 'value' => $tbc], ['label' => __('Specification two'), 'value' => $tbc]]],
            ]]),
            // 5. Application & Use Case (real bullets from the product description when they exist)
            array_merge(self::newBlock('usecases'), ['placeholder' => !$uses, 'nav_label' => __('Application & Use Case'), 'title' => __('Where it works best'), 'layout' => 'grid2', 'items' => $uses
                ? array_map(fn ($t) => ['title' => $t, 'tag' => '', 'text' => '', 'image' => ''], $uses)
                : array_map(fn ($i) => ['title' => __('Use case :n', ['n' => $i]), 'tag' => __('Venue or audience'), 'text' => $L, 'image' => ''], [1, 2, 3, 4])]),
            // 6. Custom & Config
            array_merge(self::newBlock('options'), $dummy, ['nav_label' => __('Custom & Config'), 'title' => __('Make it yours'), 'lede' => $L, 'options' => [
                ['title' => __('Look and content'), 'text' => $L, 'choices' => [__('Brand skin'), __('Custom assets'), __('Multi language')]],
                ['title' => __('Hardware format'), 'text' => $L, 'choices' => [__('Fixed installation'), __('Mobile set'), __('Rental kit')]],
                ['title' => __('Integrations'), 'text' => $L, 'choices' => ['CRM', __('Payment'), __('Social sharing')]],
            ]]),
            // 7. Project Requirement
            array_merge(self::newBlock('requirements'), $dummy, ['nav_label' => __('Project Requirement'), 'title' => __('What we need from the site'), 'lede' => $L, 'items' => [
                ['title' => __('Space and power'), 'rows' => [__('Requirement one'), __('Requirement two'), __('Requirement three')]],
                ['title' => __('Network'), 'rows' => [__('Requirement one'), __('Requirement two')]],
                ['title' => __('Content and access'), 'rows' => [__('Requirement one'), __('Requirement two'), __('Requirement three')]],
            ], 'timeline' => [
                ['phase' => __('Phase one'), 'duration' => __('Duration to be confirmed')],
                ['phase' => __('Phase two'), 'duration' => __('Duration to be confirmed')],
                ['phase' => __('Phase three'), 'duration' => __('Duration to be confirmed')],
                ['phase' => __('Phase four'), 'duration' => __('Duration to be confirmed')],
            ]]),
            // 8. Pricing & Engagement
            array_merge(self::newBlock('pricing'), $dummy, ['nav_label' => __('Pricing & Engagement'), 'title' => __('Pricing and engagement'), 'lede' => $L, 'tiers' => [
                ['name' => __('Purchase'), 'price' => __('Price to be confirmed'), 'unit' => __('per installation'), 'desc' => $L, 'features' => [__('Inclusion one'), __('Inclusion two'), __('Inclusion three')], 'highlight' => false],
                ['name' => __('Rental'), 'price' => __('Price to be confirmed'), 'unit' => __('per event'), 'desc' => $L, 'features' => [__('Inclusion one'), __('Inclusion two')], 'highlight' => false],
                ['name' => __('Managed service'), 'price' => __('Price to be confirmed'), 'unit' => __('per month'), 'desc' => $L, 'features' => [__('Inclusion one'), __('Inclusion two'), __('Inclusion three')], 'highlight' => false],
            ], 'note' => __('Placeholder packages. Final pricing follows a short discovery call.')]),
            // 9. FAQ
            array_merge(self::newBlock('faq'), $dummy, ['nav_label' => 'FAQ', 'title' => __('Frequently asked questions'), 'items' => array_map(
                fn ($i) => ['q' => __('Question :n?', ['n' => $i]), 'a' => $L],
                [1, 2, 3, 4, 5]
            )]),
            // 10. Related Solution / CTA
            array_merge(self::newBlock('related'), ['nav_label' => __('Related Solution / CTA'), 'title' => __('Often combined with'), 'mode' => 'auto']),
            array_merge(self::newBlock('cta'), ['nav_label' => '', 'title' => __('Bring :name to your venue.', ['name' => $p->name]), 'text' => __('Send us the space and the date and we will come back with next steps.'), 'button' => 'Request a quote']),
        ];

        // Extra product photos become a gallery under the hero; it stays out of the numbered navigation.
        if (count($gallery) > 1) {
            array_splice($blocks, 1, 0, [array_merge(self::newBlock('gallery'), ['nav_label' => '', 'title' => __('Gallery'), 'layout' => 'grid', 'items' => $gallery])]);
        }

        return $blocks;
    }

    /** Legacy descriptions mix a paragraph or two with "Commonly used by" bullet lists. */
    public static function splitDescription(?string $html): array
    {
        $html = Cms::clean($html);
        $uses = [];
        if (preg_match_all('#<li>(.*?)</li>#is', $html, $m)) {
            $uses = array_values(array_filter(array_map(fn ($t) => trim(html_entity_decode(strip_tags($t))), $m[1])));
        }
        $lead = preg_replace('#<(ul|ol)>.*?</\1>#is', '', $html);
        $lead = preg_replace('#<p>\s*(Commonly used by|Used by|Ideal for|Suitable for)[^<]*:?\s*</p>#i', '', $lead);
        $lead = trim(preg_replace('#<p>\s*</p>#', '', $lead));
        return [$lead, $uses];
    }
}
