@extends('catalog.layout', ['pageType' => 'product'])
@php
    use App\Support\Cms; use App\Support\Icon; use App\Support\Microsite; use Illuminate\Support\Str;
    $url = url()->current();
    $thumb = $product->coverUrl();
    $blocks = array_values(array_filter($ms['blocks'], fn ($b) => $b['enabled'] ?? true));
    // Anchors: readable, unique. The hero always owns #overview.
    $used = []; $toc = [];
    foreach ($blocks as $i => $b) {
        $base = $b['type'] === 'hero' ? 'overview' : (Str::slug($b['nav_label'] ?? '') ?: $b['type']);
        $id = $base; $n = 2;
        while (in_array($id, $used, true)) $id = $base . '-' . $n++;
        $used[] = $id;
        $blocks[$i]['_id'] = $id;
        if (trim($b['nav_label'] ?? '') !== '') $toc[] = [$id, $b['nav_label']];
    }
    $addAttrs = 'data-add="' . e($product->slug) . '" data-name="' . e($product->name) . '" data-art="' . e($thumb) . '" data-url="' . e($url) . '" data-with-cfg aria-pressed="false"';
    $accentStyle = Cms::accentVars($ms['accent'] ?? '');
    $hero = collect($blocks)->firstWhere('type', 'hero');
    $ctaLabel = $hero['cta_label'] ?? 'Request a quote';
@endphp
@section('title', $product->seo_title ?: $product->name)
@section('description', $product->seo_description ?: $product->summary)
@section('og_image', $product->og_image ? Cms::img($product->og_image) : $thumb)
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><a href="{{ route('sections', $section->slug) }}" class="hide-m">{{ $section->name }}</a><span class="sep hide-m">/</span>@if (\App\Models\Product::live()->where('category_id', $category->id)->count() > 1)<a href="{{ route('products', [$section->slug, $category->slug]) }}" class="hide-m">{{ $category->name }}</a>@else<span class="hide-m">{{ $category->name }}</span>@endif<span class="sep hide-m">/</span><b>{{ $product->name }}</b>@endsection

@section('content')
<div class="wrap ms-top">
  <div class="ms {{ $accentStyle ? 'has-acc' : '' }}" style="{{ $accentStyle }}">
    <div class="ms-body">
        @php
            // Section pills sit under the hero; the hero itself is not listed.
            $barToc = array_values(array_filter($toc, fn ($t) => $t[0] !== 'overview'));
            $bar = count($barToc) > 1 ? view('catalog.partials.msbar', ['items' => $barToc])->render() : '';
            $hasHero = collect($blocks)->contains('type', 'hero');
        @endphp
        @unless ($hasHero){!! $bar !!}@endunless

        @php $tocPos = collect($barToc)->pluck(0)->flip(); @endphp
        @foreach ($blocks as $b)
            @php
                $own = Cms::accentVars($b['accent'] ?? '');
                $bgImg = ($b['bg'] ?? '') === 'image' && !empty($b['bg_image']) ? "background-image:url('" . Cms::img($b['bg_image']) . "');" : '';
                $idx = isset($tocPos[$b['_id']]) ? str_pad($tocPos[$b['_id']] + 1, 2, '0', STR_PAD_LEFT) : '';
                $label = $b['nav_label'] ?? '';
                $classes = 'blk bg-' . ($b['bg'] ?? 'default') . ' an-' . ($b['animation'] ?? 'rise') . ' ts-' . ($b['title_style'] ?? 'default') . ($own ? ' has-acc' : '') . ' t-' . $b['type'] . ($b['type'] === 'hero' ? ' p-hero' : '');
            @endphp
            <section class="{{ $classes }}" id="{{ $b['_id'] }}" style="{{ $own }}{{ $bgImg }}">
                @includeIf('catalog.blocks.' . $b['type'], compact('b', 'idx', 'label', 'product', 'section', 'category', 'related', 'addAttrs', 'url'))
            </section>
            @if ($b['type'] === 'hero'){!! $bar !!}@endif
        @endforeach
    </div>
  </div>
</div>
@endsection

@section('mbar')
<div class="mbar"><b>{{ $product->name }}</b><button class="addbtn" data-add="{{ $product->slug }}" data-name="{{ $product->name }}" data-art="{{ $thumb }}" data-url="{{ $url }}" aria-pressed="false" aria-label="{{ __('Add :name to shortlist', ['name' => $product->name]) }}">{{ Icon::svg('plus', 18) }}</button><a class="btn btn-p btn-s" href="{{ route('inquiry', ['product' => $product->slug]) }}">{{ __('Request quote') }}</a></div>
@endsection
