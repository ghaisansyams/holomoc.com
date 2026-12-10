@extends('catalog.layout', ['pageType' => 'about'])
@php
    use App\Support\Cms; use App\Support\CmsDefaults; use App\Support\Icon;
    $sample = CmsDefaults::about();
    $points = array_values(array_filter(array_map('trim', preg_split('/(?<=[.!?])\s+/', trim($page['mission'])))));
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

{{-- 2. What we are --}}
<section class="sec">
    <div class="wrap">
        <span class="eyebrow" data-fade>{{ $page['what_title'] }}</span>
        <p class="ab-statement" data-fade>{{ $page['statement'] }}</p>
        <div class="ab-story" data-fade>
            @foreach (preg_split('/\R{2,}/', trim($page['story'])) as $para)<p>{{ $para }}</p>@endforeach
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

{{-- 4. Vision & Mission --}}
<section class="sec">
    <div class="wrap">
        <span class="eyebrow" data-fade>{{ $page['vm_title'] }}</span>
        <div class="ab-vision" data-fade>
            <h2>{{ __('Vision') }}@if ($page['vision'] === $sample['vision'])<span class="au-draft">{{ __('Sample text') }}</span>@endif</h2>
            <p>{{ $page['vision'] }}</p>
        </div>
        <h2 class="ab-mhead" data-fade>{{ __('Mission') }}@if ($page['mission'] === $sample['mission'])<span class="au-draft">{{ __('Sample text') }}</span>@endif</h2>
        <ol class="ab-mission">
            @foreach ($points as $m)<li data-fade><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><p>{{ $m }}</p></li>@endforeach
        </ol>
    </div>
</section>

{{-- 5. Our Team --}}
@if (!empty($page['team']))
<section class="sec au-flush">
    <div class="wrap">
        <div class="sec-head" data-fade><span class="eyebrow">{{ $page['team_intro'] }}</span><h2 class="h-2">{{ $page['team_title'] }}</h2></div>
        @php $n = count($page['team']); @endphp
        <ul class="ab-team {{ $n === 7 ? '' : 'is-even' }}" style="--cols: {{ $n <= 4 ? $n : ($n % 3 === 0 ? 3 : 4) }}">
            @foreach ($page['team'] as $m)
                <li data-fade>
                    <img src="{{ Cms::img($m['image'] ?? '', asset('revamp/team-dummy.svg')) }}" alt="{{ $m['name'] }}" width="400" height="480" loading="lazy">
                    <h3 class="notranslate" translate="no">{{ $m['name'] }}</h3>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- 6. Our Future Initiatives --}}
<section class="sec au-flush">
    <div class="wrap">
        <div class="sec-head" data-fade><h2 class="h-2">{{ $page['future_title'] }}</h2></div>
        <article class="ab-lab" data-fade>
            <img src="{{ Cms::img($page['lab_image'], asset('revamp/hero/hero-warehouse.jpg')) }}" alt="{{ $page['lab_name'] }}" width="1600" height="900" loading="lazy">
            <div class="ab-lab-body">
                <h3 class="notranslate" translate="no">{{ $page['lab_name'] }}</h3>
                <p>{{ $page['lab_text'] }}</p>
                @if (!empty($page['lab_items']))<ul class="notranslate" translate="no">@foreach ($page['lab_items'] as $i)<li>{{ $i }}</li>@endforeach</ul>@endif
                @if (!empty($page['lab_url']))<a class="btn btn-p" href="{{ $page['lab_url'] }}" target="_blank" rel="noopener">{{ __('Visit :name', ['name' => $page['lab_name']]) }} {{ Icon::svg('arrow', 18) }}</a>@endif
            </div>
        </article>
    </div>
</section>
<div style="height:24px"></div>
@endsection

@push('data')
<script src="{{ asset('revamp/journey.js') }}?v={{ filemtime(public_path('revamp/journey.js')) }}" defer></script>
@endpush
