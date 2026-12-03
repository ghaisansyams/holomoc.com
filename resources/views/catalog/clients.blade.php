@extends('catalog.layout', ['pageType' => 'clients'])
@php use App\Support\Icon; @endphp
@section('title', __('Our Clients'))
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ __('Our Clients') }}</b>@endsection

@section('content')
<header class="phead">
    <div class="wrap">
        <span class="eyebrow rv">{{ __('Our clients') }}</span>
        <h1 class="rv d1">{{ __('Brands and institutions we build for.') }}</h1>
        <p class="lede rv d2">{{ __('From national museums to banks and automotive brands, Holomoc has delivered immersive installations, displays and interactive experiences since :year.', ['year' => config('holomoc.founded')]) }}</p>
    </div>
</header>

<div style="border-block:1px solid var(--line);margin-top:24px">
  <div class="wrap">
    <div class="stats" style="border:0">
        @foreach (config('holomoc.stats') as $s)
            <div class="stat rv"><b data-count="{{ $s['value'] }}" data-suffix="{{ __($s['suffix']) }}">{{ $s['value'] }}{{ __($s['suffix']) }}</b><span>{{ __($s['label']) }}</span></div>
        @endforeach
    </div>
  </div>
</div>

<section class="sec">
    <div class="wrap">
        <div class="logo-grid">
            @foreach (config('holomoc.clients') as $i => [$f, $n])
                <figure class="rv d{{ $i % 4 }}"><div class="logo-tile"><img src="{{ asset("revamp/clients/$f.png") }}" alt="{{ $n }}" loading="lazy" width="92" height="92"></div><figcaption>{{ $n }}</figcaption></figure>
            @endforeach
        </div>
    </div>
</section>

@include('catalog.partials.cta', ['title' => __('Join the list.'), 'text' => __('Tell us what you want people to feel when they walk in. We will take it from there.')])
@endsection
