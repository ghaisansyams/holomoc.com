@extends('catalog.layout', ['pageType' => 'home'])
@php use App\Support\Art; use App\Support\Cms; use App\Support\Icon; $h = $home['hero']; @endphp
@section('title', trim(strip_tags(str_replace(['{', '}'], '', $h['title']))))
@section('crumbs')<b>{{ __('Home') }}</b>@endsection

@section('content')
<section class="hero">
    @if (!empty($h['video_url']))
        <video class="hero-art" src="{{ $h['video_url'] }}" autoplay muted loop playsinline preload="metadata" aria-hidden="true" style="object-fit:cover"></video>
    @else
        @if (!empty($h['image']))
            <img class="hero-art" src="{{ Cms::img($h['image']) }}" alt="" width="1600" height="900" fetchpriority="high">
        @else
            <img class="hero-art only-dark" src="{{ Art::url('projection', 'holomoc-hero', 'wide') }}" alt="" width="1600" height="900" fetchpriority="high">
            <img class="hero-art only-light" src="{{ Art::url('projection', 'holomoc-hero', 'wide', true) }}" alt="" width="1600" height="900">
        @endif
    @endif
    <div class="wrap">
        @if ($h['eyebrow'])<span class="eyebrow rv">{{ $h['eyebrow'] }}</span>@endif
        <h1 class="h-display rv d1">{{ Cms::accentTitle($h['title']) }}</h1>
        @if ($h['lede'])<p class="lede rv d2">{{ $h['lede'] }}</p>@endif
        <div class="hero-cta rv d3">
            @if (!empty($h['cta_primary']['label']))<a class="btn btn-p" href="{{ $h['cta_primary']['href'] ?: '#catalog' }}">{{ $h['cta_primary']['label'] }} {{ Icon::svg('arrow', 18) }}</a>@endif
            @if (!empty($h['cta_secondary']['label']))<a class="btn btn-g" href="{{ $h['cta_secondary']['href'] ?: '#finder' }}">{{ $h['cta_secondary']['label'] }}</a>@endif
        </div>
        @if (!empty($h['chips']))<div class="hero-meta rv d3">@foreach ($h['chips'] as $c)<span class="chip">{{ $c }}</span>@endforeach</div>@endif
        <span id="catalog"></span>
    </div>
</section>

@foreach ($home['blocks'] as $b)
    @continue(!($b['visible'] ?? true))
    @include('catalog.partials.home-block', ['b' => $b])
@endforeach
@endsection

@push('data')
<script>window.__FINDER = @json($finder);</script>
@endpush
