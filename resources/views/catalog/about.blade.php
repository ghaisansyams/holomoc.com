@extends('catalog.layout', ['pageType' => 'about'])
@php
    use App\Support\Cms; use App\Support\CmsDefaults; use App\Support\Icon;
    $sample = CmsDefaults::about();
    $isLorem = fn ($t) => str_starts_with(trim((string) $t), 'Lorem ipsum');
@endphp
@section('title', __('About Us'))
@section('description', $page['lede'])
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ __('About Us') }}</b>@endsection

@section('content')
{{-- 1. About Us --}}
<header class="ab-hero">
    <div class="wrap">
        <span class="eyebrow" data-fade>{{ $page['eyebrow'] }}</span>
        {{-- the headline breaks on purpose before "since", so the year never ends up alone on a line --}}
        @php $lines = preg_split('/\s+(?=since\b)/i', $page['title'], 2); @endphp
        <h1 class="ab-title" data-fade>@foreach ($lines as $line)<span>{{ $line }}</span> @endforeach</h1>
        <p class="ab-lede" data-fade>{{ $page['lede'] }}</p>
        <figure class="ab-stage" data-fade>
            <img src="{{ Cms::img($page['image'], asset('revamp/hero/hero-showroom.jpg')) }}" alt="" width="1600" height="900" fetchpriority="high">
            @if (!empty($page['facts']))
                <figcaption><dl>@foreach ($page['facts'] as $f)<div><dt>{{ $f['title'] }}</dt><dd>{{ $f['text'] }}</dd></div>@endforeach</dl></figcaption>
            @endif
        </figure>
    </div>
</header>

{{-- 2. What we are: the logo on a card that turns in 3D with the scroll, the company beside it (the layout of spero.id) --}}
<section class="sec">
    <div class="wrap">
        <span class="eyebrow" data-fade>{{ $page['what_title'] }}</span>
        <div class="wa">
            <div class="wa-card" data-fade>
                <div class="wa-stage" data-turn style="--mark: url('{{ asset('h.png') }}')" role="img" aria-label="Holomoc">
                    <i class="wa-ring r1"></i><i class="wa-ring r2"></i><i class="wa-ring r3"></i>
                    <div class="wa-mark">@for ($i = 11; $i >= 0; $i--)<i style="--i: {{ $i }}" @class(['is-face' => $i === 0])></i>@endfor</div>
                    <div class="wa-name notranslate" translate="no">
                        <img class="only-dark" src="{{ asset('revamp/holomoc-white.svg') }}" alt="" width="200" height="26">
                        <img class="only-light" src="{{ asset('revamp/holomoc-ink.svg') }}" alt="" width="200" height="26">
                        <small>{{ config('holomoc.tagline') }}</small>
                    </div>
                </div>
            </div>
            <div class="wa-copy" data-fade>
                <div class="wa-word">
                    <img class="only-dark" src="{{ asset('revamp/holomoc-white.svg') }}" alt="Holomoc" width="340" height="44">
                    <img class="only-light" src="{{ asset('revamp/holomoc-ink.svg') }}" alt="Holomoc" width="340" height="44">
                </div>
                <p class="wa-lead">{{ $page['statement'] }}</p>
                @foreach (preg_split('/\R{2,}/', trim($page['story'])) as $para)<p class="wa-text">{{ $para }}</p>@endforeach
                <div class="wa-since" aria-label="{{ $page['since_from'] }} {{ $page['since_to'] }}"><b>{{ $page['since_from'] }}</b><i aria-hidden="true"></i><b>{{ $page['since_to'] }}</b></div>
            </div>
        </div>
        <ul class="ab-areas">
            @foreach ($page['categories'] as $c)
                <li data-fade><span class="ab-ic">{{ Icon::svg($c['icon'] ?: 'grid', 22) }}</span><h3>{{ $c['title'] }}</h3><p>{{ $c['text'] }}</p></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 3. Our Journey: the page scrolls down, the timeline moves sideways --}}
@if (!empty($page['journey']))
<section class="jn" data-journey aria-label="{{ $page['journey_title'] }}">
    <div class="jn-pin">
        <div class="wrap jn-head" data-fade>
            <h2 class="h-2">{{ $page['journey_title'] }}</h2>
            <div class="jn-bar" aria-hidden="true"><i data-journey-bar></i></div>
        </div>
        <div class="jn-view" data-journey-view data-fade tabindex="0">
            <ol class="jn-track" data-journey-track>
                @foreach ($page['journey'] as $s)
                    <li class="jn-stop">
                        <button type="button" class="jn-photo" data-journey-zoom data-caption="{{ $s['year'] }}, {{ $s['title'] }}" aria-label="{{ __('Enlarge photo of :year', ['year' => $s['year']]) }}"><img src="{{ Cms::img($s['image'], asset('revamp/hero/hero-showroom.jpg')) }}" alt="" width="900" height="600" loading="lazy"></button>
                        <div class="jn-line" aria-hidden="true"><i></i></div>
                        <b class="jn-year">{{ $s['year'] }}</b>
                        <h3>{{ $s['title'] }}</h3>
                        <p @if ($isLorem($s['text'])) class="notranslate" translate="no" @endif>{{ $s['text'] }}</p>
                        @if ($isLorem($s['text']))<span class="au-draft">{{ __('Sample text') }}</span>@endif
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
    <dialog class="jn-pop" data-journey-pop aria-label="{{ __('Photo') }}">
        <img alt="">
        <p></p>
        <button type="button" class="iconbtn" aria-label="{{ __('Close') }}">{{ Icon::svg('x', 18) }}</button>
    </dialog>
</section>
@endif

{{-- 4. Vision & Mission: a large heading, then two numbered cards side by side (the layout of spero.id) --}}
<section class="sec">
    <div class="wrap">
        <span class="eyebrow" data-fade>{{ $page['vm_title'] }}</span>
        <h2 class="vm-heading" data-fade>{{ $page['vm_heading'] }}</h2>
        <div class="vm-grid">
            @foreach (['vision' => __('Vision'), 'mission' => __('Mission')] as $key => $label)
                <article class="vm-card {{ $loop->first ? 'is-first' : '' }}" data-fade>
                    <span class="vm-no" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $label }}</h3>
                    <i class="vm-rule" aria-hidden="true"></i>
                    <p>{{ $page[$key] }}</p>
                    @if ($page[$key] === $sample[$key])<span class="au-draft">{{ __('Sample text') }}</span>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Our Team --}}
@if (!empty($page['team']))
<section class="sec au-flush">
    <div class="wrap">
        <div class="sec-head" data-fade><span class="eyebrow">{{ $page['team_intro'] }}</span><h2 class="h-2">{{ $page['team_title'] }}</h2></div>
        {{-- cards as on spero.id: a short accent line, a rounded photo, the name and a motto. No job titles. --}}
        <ul class="tm-grid">
            @foreach ($page['team'] as $m)
                <li data-fade>
                    <article class="tm-card">
                        <div class="tm-photo"><img src="{{ Cms::img($m['image'] ?? '', asset('revamp/team-dummy.svg')) }}" alt="{{ $m['name'] }}" width="124" height="124" loading="lazy"></div>
                        <h3 class="notranslate" translate="no">{{ $m['name'] }}</h3>
                        @if (!empty($m['quote']))<p class="tm-quote">{{ $m['quote'] }}</p>@endif
                    </article>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- 6. Our Future Initiatives: a gallery to swipe or step through, each photo with its title and subtitle underneath --}}
@if (!empty($page['future']))
<section class="sec au-flush">
    <div class="wrap">
        <div class="cr" data-carousel data-fade>
            <div class="cr-head">
                <h2 class="h-2">{{ $page['future_title'] }}@if ($page['future'] === $sample['future'])<span class="au-draft">{{ __('Sample text') }}</span>@endif</h2>
                <div class="cr-nav">
                    <button type="button" class="iconbtn cr-prev" data-carousel-prev aria-label="{{ __('Previous') }}">{{ Icon::svg('arrow', 18) }}</button>
                    <button type="button" class="iconbtn" data-carousel-next aria-label="{{ __('Next') }}">{{ Icon::svg('arrow', 18) }}</button>
                </div>
            </div>
            <ul class="cr-track" data-carousel-track tabindex="0" aria-label="{{ $page['future_title'] }}">
                @foreach ($page['future'] as $it)
                    <li class="cr-item">
                        <figure>
                            <div class="cr-photo"><img src="{{ Cms::img($it['image'], asset('revamp/hero/hero-showroom.jpg')) }}" alt="{{ $it['title'] }}" width="960" height="640" loading="lazy" draggable="false"></div>
                            <figcaption><h3>{{ $it['title'] }}</h3><p @if ($isLorem($it['text'])) class="notranslate" translate="no" @endif>{{ $it['text'] }}</p></figcaption>
                        </figure>
                    </li>
                @endforeach
            </ul>
            <div class="cr-bar" aria-hidden="true"><i data-carousel-bar></i></div>
        </div>
    </div>
</section>
@endif
<div style="height:24px"></div>
@endsection

@push('data')
<script src="{{ asset('revamp/journey.js') }}?v={{ filemtime(public_path('revamp/journey.js')) }}" defer></script>
@endpush
