@extends('catalog.layout', ['pageType' => 'all-products'])
@php use App\Support\Icon; use App\Support\Scene3d; @endphp
@section('title', __('All products'))
@section('description', __('Every Holomoc solution in one place: projection mapping, displays, interactive media, AI and more.'))
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ __('All products') }}</b>@endsection

@section('content')
<header class="phead has-photo">
    <div class="wrap">
        <span class="eyebrow rv">{{ __('Catalog') }}</span>
        <h1 class="rv d1">{{ __('All products') }}</h1>
        <p class="lede rv d2">{{ __('Every solution from every category, in one place. Filter by section or search by name.') }}</p>
        @include('catalog.partials.phead-meta', [
            'stats' => [['n' => $products->count(), 'label' => $products->count() === 1 ? __('Solution') : __('Solutions')], ['n' => $sections->count(), 'label' => __('Sections')], ['n' => $categoryCount, 'label' => __('Categories')]],
            'primary' => ['href' => route('inquiry'), 'label' => __('Request a quote')],
            'secondary' => null,
        ])
        <div class="phead-scene rv d2" aria-hidden="true">{!! Scene3d::render('other') !!}</div>
    </div>
</header>

<div class="wrap allp" data-allp>
    <div class="allp-bar">
        <div class="allp-tabs" role="group" aria-label="{{ __('Filter by section') }}">
            <button type="button" class="allp-tab" data-sectab="all" aria-pressed="true">{{ __('All') }} <i>{{ $products->count() }}</i></button>
            @foreach ($sections as $s)
                <button type="button" class="allp-tab" data-sectab="{{ $s->slug }}" aria-pressed="false">{{ $s->name }} <i>{{ $s->count }}</i></button>
            @endforeach
        </div>
        <label class="allp-search">
            {{ Icon::svg('search', 18) }}
            <input type="search" data-allp-q placeholder="{{ __('Search products') }}" autocomplete="off" aria-label="{{ __('Search products') }}">
        </label>
    </div>

    <p class="allp-count" aria-live="polite">{{ __('Showing') }} <b data-allp-count>{{ $products->count() }}</b> {{ __('of') }} {{ $products->count() }}</p>

    <div class="grid g3 allp-grid">
        @foreach ($products as $p)
            <div class="allp-item" data-sec="{{ $p->category->section->slug }}" data-q="{{ \Illuminate\Support\Str::lower($p->name . ' ' . $p->summary . ' ' . $p->category->name . ' ' . $p->category->section->name) }}">
                @include('catalog.partials.pcard', ['p' => $p])
            </div>
        @endforeach
    </div>
    @if ($products->isEmpty())<div class="empty">{{ __('Nothing is published here yet.') }}</div>@endif
    <div class="empty" data-allp-empty hidden>{{ __('No products match your search.') }}</div>
</div>

<div style="height:56px"></div>
@include('catalog.partials.cta', ['title' => __('Need something that is not on the shelf?'), 'text' => __('Every installation here started as a custom brief. Share yours and we will scope it.')])
@endsection
