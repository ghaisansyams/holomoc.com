@extends('catalog.layout', ['pageType' => 'section'])
@php use App\Support\Art; use App\Support\Icon; $top = $section->categories->filter(fn ($x) => !$x->parent_id || !$section->categories->contains('id', $x->parent_id)); @endphp
@section('title', $section->name)
@section('description', $section->description ?: '')
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ $section->name }}</b>@endsection

@section('content')
@php
    $photo = $section->image ? ['src' => \App\Support\Cms::img($section->image), 'name' => $section->name] : null;
    $kind = \App\Support\Scene3d::sectionKind($section->slug);
@endphp
<header class="phead has-photo">
    <div class="wrap">
        <h1 class="rv d1">{{ $section->name }}</h1>
        @if ($section->description)<p class="lede rv d2">{{ $section->description }}</p>@endif
        <div class="cat-tabs rv d3">
            @foreach ($top as $c)
                <a class="chip" href="#cat-{{ $c->slug }}">{{ $c->name }}</a>
            @endforeach
        </div>
        @include('catalog.partials.phead-meta', [
            'stats' => [['n' => $products->count(), 'label' => $products->count() === 1 ? __('Solution') : __('Solutions')], ['n' => $top->count(), 'label' => __('Categories')]],
            'primary' => ['href' => route('inquiry'), 'label' => __('Request a quote')],
            'secondary' => $top->isNotEmpty() ? ['href' => '#cat-' . $top->first()->slug, 'label' => __('Browse the catalog')] : null,
        ])
        @include('catalog.partials.phead-photo', ['photo' => $photo, 'kind' => $kind])
    </div>
</header>

<div class="wrap">
    @foreach ($top as $c)
        @php $ids = $section->categories->where('parent_id', $c->id)->pluck('id')->push($c->id); $items = $products->whereIn('category_id', $ids)->values(); @endphp
        <section class="cat-block" id="cat-{{ $c->slug }}" style="scroll-margin-top:84px">
            <header>
                <div>
                    <span class="eyebrow">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="h-2" style="margin-top:10px">{{ $c->name }}</h2>
                    @if ($c->description)<p class="muted" style="margin-top:8px;max-width:60ch">{{ $c->description }}</p>@endif
                </div>
                <a class="btn btn-g btn-s" href="{{ route('products', [$section->slug, $c->slug]) }}">{{ __('View category') }} {{ Icon::svg('arrow', 16) }}</a>
            </header>
            @if ($items->count())
                <div class="grid g3">@foreach ($items as $p) @include('catalog.partials.pcard', ['p' => $p]) @endforeach</div>
            @else
                <div class="empty">{{ __('No products are published in this category yet.') }}</div>
            @endif
        </section>
    @endforeach
</div>

@include('catalog.partials.cta', ['title' => __('Not sure which one fits?'), 'text' => __('Describe the venue and the goal. We will recommend a combination from :name and beyond.', ['name' => $section->name])])
@endsection
