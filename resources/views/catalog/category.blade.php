@extends('catalog.layout', ['pageType' => 'category'])
@php use App\Support\Art; use App\Support\Icon; @endphp
@section('title', __(':category in :section', ['category' => $category->name, 'section' => $section->name]))
@section('description', $category->description ?: '')
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><a href="{{ route('sections', $section->slug) }}" class="hide-m">{{ $section->name }}</a><span class="sep hide-m">/</span><b>{{ $category->name }}</b>@endsection

@section('content')
@php
    $photo = $category->image ? ['src' => \App\Support\Cms::img($category->image), 'name' => $category->name] : null;
    $kind = \App\Support\Scene3d::kindFor(\App\Support\Scene3d::sectionKind($section->slug), $category->slug);
@endphp
<header class="phead has-photo">
    <div class="wrap">
        <span class="eyebrow rv">{{ $section->name }}</span>
        <h1 class="rv d1">{{ $category->name }}</h1>
        @if ($category->description)<p class="lede rv d2">{{ $category->description }}</p>@endif
        @include('catalog.partials.phead-meta', [
            'stats' => [['n' => $products->count(), 'label' => $products->count() === 1 ? __('Solution') : __('Solutions')]],
            'primary' => ['href' => route('inquiry'), 'label' => __('Request a quote')],
            'secondary' => ['href' => route('sections', $section->slug), 'label' => $section->name],
        ])
        @include('catalog.partials.phead-photo', ['photo' => $photo, 'kind' => $kind])
    </div>
</header>

<div class="wrap" style="padding-top:20px">
    <div class="filters" data-filter-bar role="group" aria-label="Filter by goal">
        <span class="muted" style="font-size:13px;margin-right:6px">{{ __('Goal') }}</span>
        <button class="chip" data-f="all" aria-pressed="true">{{ __('All') }}</button>
        @foreach (config('holomoc.goals') as $k => $label)
            <button class="chip" data-f="{{ $k }}" aria-pressed="false">{{ __($label) }}</button>
        @endforeach
    </div>
    <div class="grid g3">@foreach ($products as $p) @include('catalog.partials.pcard', ['p' => $p]) @endforeach</div>
    <div class="empty" id="emptyFilter" hidden>{{ __('No product here matches that goal yet.') }} <a href="{{ route('inquiry') }}" style="color:var(--accent-text);text-decoration:underline">{{ __('Ask us for a custom build') }}</a>.</div>
    @if ($products->isEmpty())<div class="empty">{{ __('No products are published in this category yet.') }}</div>@endif

    @php $siblings = $section->categories()->where('status', 1)->where('id', '!=', $category->id)->orderBy('order')->get(); @endphp
    @if ($siblings->count())
        <div style="margin-top:56px">
            <span class="eyebrow">{{ __('Also in :name', ['name' => $section->name]) }}</span>
            <div class="cat-tabs">@foreach ($siblings as $c)<a class="chip" href="{{ route('products', [$section->slug, $c->slug]) }}">{{ $c->name }}</a>@endforeach</div>
        </div>
    @endif
</div>

<div style="height:56px"></div>
@include('catalog.partials.cta', ['title' => __('Need something that is not on the shelf?'), 'text' => __('Every installation here started as a custom brief. Share yours and we will scope it.')])
@endsection
