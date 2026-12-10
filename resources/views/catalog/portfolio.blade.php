@extends('catalog.layout', ['pageType' => 'portfolio'])
@section('title', $page['title'])
@section('description', $page['lede'])
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ $page['title'] }}</b>@endsection

@section('content')
<header class="phead">
    <div class="wrap">
        <h1 class="rv">{{ $page['title'] }}</h1>
        <p class="lede rv d1">{{ $page['lede'] }}</p>
    </div>
</header>
<div class="wrap">
    <ul class="pf-grid">
        @foreach ($page['items'] as $w)
            <li class="pf-item rv d{{ $loop->index % 3 }}">
                <figure class="pf-window">
                    <span class="pf-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <img src="{{ \App\Support\Cms::img($w['image'], asset('revamp/hero/hero-showroom.jpg')) }}" alt="{{ $w['title'] }}" width="960" height="720" loading="lazy">
                    @if (!empty($w['illustration']))<figcaption>{{ __('Illustration') }}</figcaption>@endif
                </figure>
                <p class="pf-meta">{{ $w['tag'] }}</p>
                <h2>{{ $w['title'] }}</h2>
                <p class="pf-text">{{ $w['text'] }}</p>
                <p class="pf-client"><span>{{ __('Client') }}</span><b class="notranslate" translate="no">{{ $w['client'] }}</b></p>
            </li>
        @endforeach
    </ul>
</div>
<div style="height:56px"></div>
@include('catalog.partials.cta', ['title' => __('Have a venue or a brief in mind?'), 'text' => __('Tell us about the space, the audience and the date. We will come back with a concept and a rough budget.')])
@endsection
