@extends('catalog.layout', ['pageType' => 'clients'])
@php use App\Support\Icon; @endphp
@section('title', __('Our Clients'))
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ __('Our Clients') }}</b>@endsection

@section('content')
<header class="phead">
    <div class="wrap">
        <span class="eyebrow rv">{{ $page['eyebrow'] }}</span>
        <h1 class="rv d1">{{ $page['title'] }}</h1>
        <p class="lede rv d2">{{ $page['lede'] }}</p>
    </div>
</header>

<div style="border-block:1px solid var(--line);margin-top:24px">
  <div class="wrap">
    <div class="stats" style="border:0">
        @foreach ($page['stats'] as $s)
            <div class="stat rv"><b data-count="{{ $s['value'] }}" data-suffix="{{ $s['suffix'] }}">{{ $s['value'] }}{{ $s['suffix'] }}</b><span>{{ $s['label'] }}</span></div>
        @endforeach
    </div>
  </div>
</div>

<section class="sec">
    <div class="wrap">
        <div class="logo-grid">
            @foreach ($page['items'] as $i => $cl)
                <figure class="rv d{{ $i % 4 }}"><div class="logo-tile"><img src="{{ \App\Support\Cms::img($cl['image']) }}" alt="{{ $cl['name'] }}" loading="lazy" width="92" height="92"></div><figcaption>{{ $cl['name'] }}</figcaption></figure>
            @endforeach
        </div>
    </div>
</section>

@include('catalog.partials.cta', ['title' => $page['cta_title'], 'text' => $page['cta_text']])
@endsection
