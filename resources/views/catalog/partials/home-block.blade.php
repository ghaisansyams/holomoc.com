@php
    use App\Support\Art; use App\Support\Cms; use App\Support\Icon; use Illuminate\Support\Str;
    $head = function () use ($b) {
        return view('catalog.partials.sec-head', ['b' => $b])->render();
    };
@endphp
@switch ($b['type'])

@case('pillars')
@if (!empty($b['items']))
<section class="sec" style="padding-block:0 clamp(40px,6vw,72px)"><div class="wrap">
    {!! $head() !!}
    <div class="grid {{ count($b['items']) === 3 ? 'g3' : 'g4' }} pillars">
        @foreach ($b['items'] as $i => $pl)
            <a href="{{ $pl['href'] ?: '#' }}" class="card lift holo-b pillar rv d{{ $i % 4 }}">
                <span class="pi">{{ Icon::svg($pl['icon'] ?: 'grid', 22) }}</span>
                <h3>{{ $pl['title'] }}</h3><p>{{ $pl['text'] }}</p>
                <span class="go">{{ __('Browse') }} {{ Icon::svg('arrow', 15) }}</span>
            </a>
        @endforeach
    </div>
</div></section>
@endif
@break

@case('stats')
@if (!empty($b['items']))
@if (!empty($b['title']) || !empty($b['eyebrow']) || !empty($b['text']))
<section class="sec" style="padding-bottom:0"><div class="wrap">{!! $head() !!}</div></section>
@endif
<div style="border-block:1px solid var(--line);margin-bottom:clamp(40px,6vw,72px)"><div class="wrap"><div class="stats" style="border:0">
    @foreach ($b['items'] as $s)
        <div class="stat rv"><b data-count="{{ $s['value'] }}" data-suffix="{{ $s['suffix'] ?? '' }}">{{ $s['value'] }}{{ $s['suffix'] ?? '' }}</b><span>{{ $s['label'] }}</span></div>
    @endforeach
</div></div></div>
@endif
@break

@case('impact')
@if (!empty($b['items']))
<section class="sec" style="padding-top:0"><div class="wrap">
    {!! $head() !!}
    <div class="grid {{ count($b['items']) === 3 ? 'g3' : 'g4' }} pillars" style="margin-top:0">
        @foreach ($b['items'] as $i => $it)
            <button type="button" class="card lift holo-b pillar impact-c rv d{{ $i % 4 }}" data-impact-open="impact-{{ $i }}" aria-haspopup="dialog">
                <span class="pi">{{ Icon::svg($it['icon'] ?: 'grid', 22) }}</span>
                <h3>{{ $it['title'] }}</h3><p>{{ $it['text'] }}</p>
                <span class="go">{{ __('View details') }} {{ Icon::svg('plus', 15) }}</span>
            </button>
        @endforeach
    </div>
    @foreach ($b['items'] as $i => $it)
        @php $img = Cms::img($it['image'] ?? ''); @endphp
        <dialog class="impact" id="impact-{{ $i }}" aria-labelledby="impact-{{ $i }}-t">
            <button type="button" class="impact-x" data-impact-close aria-label="{{ __('Close') }}">{{ Icon::svg('x', 20) }}</button>
            @if ($img)<img class="impact-img" src="{{ $img }}" alt="{{ $it['title'] }}" loading="lazy">@endif
            <div class="impact-body">
                <h3 id="impact-{{ $i }}-t">{{ $it['title'] }}</h3>
                <p>{{ $it['detail'] ?: $it['text'] }}</p>
            </div>
        </dialog>
    @endforeach
</div></section>
@pushOnce('data', 'impact-js')
<script>
(function () {
    document.addEventListener('click', function (e) {
        var open = e.target.closest('[data-impact-open]');
        if (open) { var d = document.getElementById(open.dataset.impactOpen); if (d && d.showModal) { d.showModal(); document.documentElement.style.overflow = 'hidden'; } return; }
        var d2 = e.target.closest('dialog.impact');
        if (e.target.closest('[data-impact-close]') || (d2 && e.target === d2)) d2.close();
    });
    document.addEventListener('close', function (e) {
        if (e.target.matches && e.target.matches('dialog.impact')) document.documentElement.style.overflow = '';
    }, true);
})();
</script>
@endPushOnce
@endif
@break

@case('featured')
@case('projects')
<section class="sec"><div class="wrap">
    {!! $head() !!}
    @if ($b['_items']->isNotEmpty())
        <div class="grid {{ $b['type'] === 'featured' ? 'g4' : 'g3' }}">@foreach ($b['_items'] as $p) @include('catalog.partials.pcard', ['p' => $p]) @endforeach</div>
    @else
        <div class="empty">{{ __('Nothing is published here yet.') }}</div>
    @endif
</div></section>
@break

@case('whatwedo')
@php
    // the sub menus of the catalog sections shown in the sidebar, with a line about each
    $works = collect($nav ?? [])->filter(fn ($n) => !isset($n['heading']) && !empty($n['all']))
        ->flatMap(fn ($section) => collect($section['children'])->map(fn ($c) => $c + ['slug' => explode('/', trim((string) parse_url($c['href'], PHP_URL_PATH), '/'))[1] ?? '']));
    $about = [
        'ai-agents' => __('AI assistants for admin, finance, legal, marketing and customer service work.'),
        'ai-integration' => __('AI built into the systems and spaces you already run.'),
        'projection-mapping-1' => __('Projection mapped onto objects and stages, turned into moving surfaces.'),
        'immersive-projection-1' => __('Domes and rooms wrapped in visuals that surround the audience.'),
        'interactive-projection' => __('Floor and wall projections that respond to the movement of visitors.'),
        'av-performance' => __('Live visuals that move with the music on stage.'),
        'digital-signage' => __('Kiosks, touch displays and signage for information and directories.'),
        'video-wall' => __('Display and system integration for command and control rooms.'),
        '3d-visualization' => __('3D configurators, models and animation that show a product from every angle.'),
    ];
@endphp
@if ($works->isNotEmpty())
<section class="sec"><div class="wrap">
    <div class="wd-head">
        <div>
            @if ($b['eyebrow'])<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
            <h2 class="wd-title">@foreach (preg_split('/(?<=\.)\s+/', $b['title']) as $line)<span>{{ $line }}</span> @endforeach</h2>
            @if ($b['text'])<p class="lede">{{ $b['text'] }}</p>@endif
        </div>
        <a class="wd-all" href="{{ route('all-products') }}">{{ $b['button'] ?? __('Our services') }} {{ Icon::svg('arrow-ur', 18) }}</a>
    </div>
    <div class="wd-grid">
        @foreach ($works as $w)
            <a class="wd-card rv d{{ $loop->index % 3 }}" href="{{ $w['href'] }}">
                <span class="wd-pic">@include('catalog.partials.work-art', ['slug' => $w['slug']])</span>
                <span class="wd-body">
                    <span class="wd-name">{{ $w['label'] }}</span>
                    <span class="wd-text">{{ $about[$w['slug']] ?? '' }}</span>
                    <span class="wd-foot"><span class="wd-no">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="wd-go">{{ Icon::svg('arrow-ur', 18) }}</span></span>
                </span>
            </a>
        @endforeach
    </div>
    {{-- same destination as "Browse the catalog": every product on one page --}}
    <div class="wd-more"><a class="btn btn-p" href="{{ route('all-products') }}">{{ __('See all') }} {{ Icon::svg('arrow', 18) }}</a></div>
</div></section>
@endif
@break

@case('portfolio')
@php $folio = \App\Support\Cms::doc('portfolio'); $best = array_slice($folio['items'], 0, 3); @endphp
@if ($best)
<section class="sec"><div class="wrap">
    <div class="pf" data-carousel>
        <div class="pf-head">
            <h2 class="pf-title">{{ $b['title'] }}</h2>
            @if ($b['text'])<p class="pf-sub">{{ $b['text'] }}</p>@endif
        </div>
        <div class="pf-tools">
            <span class="pf-hint"><i aria-hidden="true"></i>{{ __('Drag or scroll sideways') }}</span>
            <span class="pf-count notranslate" data-carousel-count aria-live="polite">01 / {{ str_pad((string) count($best), 2, '0', STR_PAD_LEFT) }}</span>
            <button type="button" class="pf-arrow is-prev" data-carousel-prev aria-label="{{ __('Previous') }}">{{ Icon::svg('arrow', 18) }}</button>
            <button type="button" class="pf-arrow" data-carousel-next aria-label="{{ __('Next') }}">{{ Icon::svg('arrow', 18) }}</button>
        </div>
        <ul class="pf-track" data-carousel-track tabindex="0" aria-label="{{ $b['title'] }}">
            @foreach ($best as $w)
                <li class="pf-card">
                    <div class="pf-copy">
                        <p class="pf-meta"><b>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) count($best), 2, '0', STR_PAD_LEFT) }}</b><i aria-hidden="true"></i>{{ $w['tag'] }}</p>
                        <h3>{{ $w['title'] }}</h3>
                        <p class="pf-text">{{ $w['text'] }}</p>
                        <p class="pf-client"><span>{{ __('Client') }}</span><b class="notranslate" translate="no">{{ $w['client'] }}</b></p>
                        <button type="button" class="pf-open" data-zoom data-src="{{ \App\Support\Cms::img($w['image']) }}" data-caption="{{ $w['title'] }}">{{ __('Open picture') }} {{ Icon::svg('arrow-ur', 17) }}</button>
                    </div>
                    <figure class="pf-window">
                        <span class="pf-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                        <img src="{{ \App\Support\Cms::img($w['image']) }}" alt="{{ $w['title'] }}" width="960" height="720" loading="lazy" draggable="false">
                        @if (!empty($w['illustration']))<figcaption>{{ __('Illustration') }}</figcaption>@endif
                    </figure>
                </li>
            @endforeach
            <li class="pf-end">
                <p class="pf-showing">{{ __('Showing :shown of :total projects', ['shown' => count($best), 'total' => count($folio['items'])]) }}</p>
                <h3>{{ __('Want to see the rest?') }}</h3>
                <p>{{ __('Every project Holomoc has to show, in one place.') }}</p>
                <a class="btn btn-p" href="{{ route('portfolio') }}">{{ __('View all projects') }} {{ Icon::svg('arrow-ur', 18) }}</a>
            </li>
        </ul>
        <dialog class="jn-pop" data-zoom-pop aria-label="{{ __('Picture') }}">
            <img alt=""><p></p>
            <button type="button" class="iconbtn" aria-label="{{ __('Close') }}">{{ Icon::svg('x', 18) }}</button>
        </dialog>
    </div>
</div></section>
@pushOnce('data', 'journey-js')
<script src="{{ asset('revamp/journey.js') }}?v={{ filemtime(public_path('revamp/journey.js')) }}" defer></script>
@endPushOnce
@endif
@break

@case('categories')
<section class="sec" style="padding-top:0"><div class="wrap">
    {!! $head() !!}
    <div class="grid g3" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr))">
        @foreach ($sectionCards as $i => $s)
            <a href="{{ route('sections', $s->slug) }}" class="card lift holo-b rv d{{ $i % 3 }}" style="overflow:hidden;display:block">
                <div style="aspect-ratio:16/8;overflow:hidden;background:var(--surface2)"><img src="{{ $s->thumb ?: Art::url(Art::kindFor($s->slug), 'section-' . $s->slug, 'card') }}" alt="" loading="lazy" width="800" height="520" style="width:100%;height:100%;object-fit:cover"></div>
                <div class="sc-body">
                    <h3 class="h-3">{{ $s->name }}</h3>
                    <span class="chip sc-count">{{ trans_choice(':count solution|:count solutions', $s->solutions, ['count' => $s->solutions]) }}</span>
                    <p class="muted" style="font-size:14px">{{ $s->categories->pluck('name')->take(3)->implode(', ') }}{{ $s->categories->count() > 3 ? ', +' . ($s->categories->count() - 3) : '' }}</p>
                </div>
            </a>
        @endforeach
    </div>
</div></section>
@break

@case('finder')
<section class="sec" style="padding-top:0" id="finder"><div class="wrap">
    <div class="finder rv">
        @if ($b['eyebrow'])<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
        <h2 class="h-2" style="margin-top:14px;max-width:20ch">{{ $b['title'] }}</h2>
        @if ($b['text'])<p class="lede" style="margin-top:12px">{{ $b['text'] }}</p>@endif
        <div class="finder-q">
            <div><h4>{{ __('What do you want to achieve?') }}</h4><div class="row">
                @foreach (config('holomoc.goals') as $k => $label)<button class="chip" data-fq="goal" data-v="{{ $k }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ __($label) }}</button>@endforeach
            </div></div>
            <div><h4>{{ __('Where will it live?') }}</h4><div class="row">
                @foreach (config('holomoc.venues') as $k => $label)<button class="chip" data-fq="venue" data-v="{{ $k }}" aria-pressed="{{ $k === 'event' ? 'true' : 'false' }}">{{ __($label) }}</button>@endforeach
            </div></div>
        </div>
        <div class="finder-out" id="finderOut" aria-live="polite"></div>
    </div>
</div></section>
@break

@case('services')
<section class="sec" style="padding-top:0"><div class="wrap">
    {!! $head() !!}
    @php $svc = array_values($b['items']); @endphp
    <div class="svx" data-svx style="--n: {{ count($svc) }}">
        @foreach ($svc as $i => $sv)
            <button type="button" class="svx-row rv d{{ $i % 4 }}" id="svx-t{{ $i }}" aria-controls="svx-p{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                <span class="n">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="t">{{ $sv['title'] }}</span>
                <span class="ar" aria-hidden="true">{{ Icon::svg('arrow', 18) }}</span>
            </button>
            <div class="svx-panel" id="svx-p{{ $i }}" role="region" aria-labelledby="svx-t{{ $i }}" @if ($i !== 0) hidden @endif>
                <span class="svx-big" aria-hidden="true">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="svx-ic">{{ Icon::svg($sv['icon'] ?: 'layers', 30) }}</span>
                <h3>{{ $sv['title'] }}</h3>
                <p>{{ $sv['text'] }}</p>
                <a class="btn btn-g btn-s" href="{{ route('inquiry') }}">{{ __('Request a quote') }}</a>
            </div>
        @endforeach
    </div>
</div></section>
@break

@case('clients')
<section class="sec" style="padding-top:0">
    <div class="wrap">
        <div class="sec-head row">
            <div style="display:grid;gap:14px">
                @if ($b['eyebrow'])<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
                <h2 class="h-2">{{ $b['title'] }}</h2>
                @if ($b['text'])<p class="muted">{{ $b['text'] }}</p>@endif
            </div>
            <a class="btn btn-p" href="{{ route('clients') }}">{{ __('All clients') }} {{ Icon::svg('arrow-ur', 18) }}</a>
        </div>
    </div>
    @php $logos = collect(Cms::doc('clients')['items']); @endphp
    <div class="marq" aria-label="{{ __('Client logos') }}"><div class="marq-track">@foreach ($logos->take((int) ceil($logos->count() / 2)) as $cl)<div class="logo-tile"><img src="{{ Cms::img($cl['image']) }}" alt="{{ $cl['name'] }}" loading="lazy" width="92" height="92"></div>@endforeach</div></div>
    <div class="marq rev" aria-hidden="true"><div class="marq-track">@foreach ($logos->skip((int) ceil($logos->count() / 2)) as $cl)<div class="logo-tile"><img src="{{ Cms::img($cl['image']) }}" alt="" loading="lazy" width="92" height="92"></div>@endforeach</div></div>
</section>
@break

@case('integration')
@if (!empty($b['top']) || !empty($b['bottom']))
<section class="sec" style="padding-top:0"><div class="wrap">
    {!! $head() !!}
    <div class="ig">
        @foreach (['top', 'bottom'] as $row)
            @if ($row === 'bottom' && !empty($b['result']))
                <div class="ig-eq rv" aria-label="{{ $b['result'] }}"><span class="ig-eqs" aria-hidden="true"><i></i><i></i></span><b>{{ $b['result'] }}</b></div>
            @endif
            @if (!empty($b[$row]))
            <ul class="ig-row">
                @foreach ($b[$row] as $i => $n)
                    @if ($i)<li class="ig-op" aria-hidden="true"><i></i></li>@endif
                    <li class="ig-node rv d{{ $i % 4 }}"><span class="ig-ic">{{ Icon::svg($n['icon'] ?: 'layers', 28) }}</span><b>{{ $n['title'] }}</b></li>
                @endforeach
            </ul>
            @endif
        @endforeach
    </div>
</div></section>
@endif
@break

@case('process')
@if (!empty($b['items']))
{{-- same scroll behaviour as Our Journey on About Us: the page scrolls down, the steps move sideways --}}
<section class="jn" data-journey aria-label="{{ $b['title'] ?: __('How we work') }}">
    <div class="jn-pin">
        <div class="wrap jn-head" data-fade>
            <div style="display:grid;gap:12px">
                @if (!empty($b['eyebrow']))<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
                <h2 class="h-2">{{ $b['title'] }}</h2>
            </div>
            <div class="jn-bar" aria-hidden="true"><i data-journey-bar></i></div>
        </div>
        <div class="jn-view" data-journey-view data-fade tabindex="0">
            <ol class="jn-track" data-journey-track>
                @foreach ($b['items'] as $i => $st)
                    <li class="jn-stop">
                        <button type="button" class="jn-photo" data-journey-zoom data-caption="{{ sprintf('%02d', $i + 1) }}, {{ $st['title'] }}" aria-label="{{ __('Enlarge photo of :year', ['year' => $st['title']]) }}"><img src="{{ Cms::img($st['image'] ?? '', asset('revamp/hero/hero-showroom.jpg')) }}" alt="" width="900" height="600" loading="lazy"></button>
                        <div class="jn-line" aria-hidden="true"><i></i></div>
                        <b class="jn-year">{{ sprintf('%02d', $i + 1) }}</b>
                        <h3>{{ $st['title'] }}</h3>
                        <p>{{ $st['text'] }}</p>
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
@pushOnce('data', 'journey-js')
<script src="{{ asset('revamp/journey.js') }}?v={{ filemtime(public_path('revamp/journey.js')) }}" defer></script>
@endPushOnce
@endif
@break

@case('articles')
<section class="sec" style="padding-top:0"><div class="wrap">
    <div class="sec-head row">
        <div style="display:grid;gap:14px;max-width:640px">
            @if ($b['eyebrow'])<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
            <h2 class="h-2">{{ $b['title'] }}</h2>
            @if ($b['text'])<p class="muted">{{ $b['text'] }}</p>@endif
        </div>
        <a class="btn btn-g btn-s" href="{{ route('articles') }}">{{ __('All articles') }} {{ Icon::svg('arrow', 16) }}</a>
    </div>
    @if ($articles->isNotEmpty())
        <div class="grid g3">@foreach ($articles as $a) @include('catalog.partials.acard', ['a' => $a]) @endforeach</div>
    @else
        <div class="empty">{{ __('No articles have been published yet.') }}</div>
    @endif
</div></section>
@break

@case('contact')
@php
    $cSlides = collect($b['slides'] ?? [])->map(fn ($x) => ['src' => Cms::img($x['image'] ?? ''), 'cap' => $x['caption'] ?? ''])->filter(fn ($x) => $x['src'])->values();
    if ($cSlides->isEmpty() && !empty($b['image'])) $cSlides = collect([['src' => Cms::img($b['image']), 'cap' => $b['caption'] ?? '']]);
    $cImg = $cSlides->first()['src'] ?? null;
    $cVid = Cms::video($b['video_url'] ?? '');
    $cVid = ($cVid && $cVid['kind'] === 'file') ? $cVid['src'] : null;
    $wa = preg_replace('/[^0-9]/', '', $contact->phone_number ?? '');
@endphp
<section class="sec" style="padding-top:0"><div class="wrap">
    <div class="reach {{ ($cImg || $cVid) ? '' : 'is-solo' }}">
        <div class="reach-t rv">
            @if ($b['eyebrow'])<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
            <h2 class="h-2" style="margin-top:14px">{{ $b['title'] }}</h2>
            @if ($b['text'])<p class="lede">{{ $b['text'] }}</p>@endif
            <div class="reach-b">
                <a class="btn btn-p" href="{{ route('inquiry') }}">{{ __($b['button'] ?: 'Request a quote') }}</a>
                @if ($wa)<a class="btn btn-g" href="https://wa.me/{{ $wa }}" rel="noopener">{{ __('Chat on WhatsApp') }}</a>@endif
            </div>
        </div>
        @if ($cImg || $cVid)
        <figure class="reach-m rv d1" @if (!$cVid && $cSlides->count() > 1) data-slides role="group" aria-roledescription="carousel" aria-label="{{ __('Holomoc projects') }}" @endif>
            @if ($cVid)
                <video src="{{ $cVid }}" @if ($cImg) poster="{{ $cImg }}" @endif autoplay muted loop playsinline preload="metadata" aria-hidden="true"></video>
            @else
                @foreach ($cSlides as $si => $sl)
                    <div class="rs {{ $si === 0 ? 'on' : '' }}" @if ($cSlides->count() > 1) role="group" aria-roledescription="slide" aria-label="{{ $si + 1 }} / {{ $cSlides->count() }}" @endif>
                        <img src="{{ $sl['src'] }}" alt="{{ $sl['cap'] }}" @if ($si > 0) loading="lazy" @endif>
                        @if ($sl['cap'])<figcaption>{{ $sl['cap'] }}</figcaption>@endif
                    </div>
                @endforeach
                @if ($cSlides->count() > 1)
                    <div class="rc">
                        <button type="button" class="rc-p" data-slides-toggle aria-label="{{ __('Pause slideshow') }}" data-pause="{{ __('Pause slideshow') }}" data-play="{{ __('Play slideshow') }}">
                            <svg class="i-pause" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                            <svg class="i-play" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                        </button>
                        @foreach ($cSlides as $si => $sl)<button type="button" class="rc-d {{ $si === 0 ? 'on' : '' }}" data-slide-go="{{ $si }}" aria-label="{{ $si + 1 }} / {{ $cSlides->count() }}"></button>@endforeach
                    </div>
                @endif
            @endif
        </figure>
        @endif
    </div>
</div></section>
@pushOnce('data', 'reach-js')
<script>
(function () {
    document.querySelectorAll('[data-slides]').forEach(function (box) {
        var slides = box.querySelectorAll('.rs'), dots = box.querySelectorAll('[data-slide-go]'), tg = box.querySelector('[data-slides-toggle]');
        var n = slides.length, i = 0, timer = null, userPaused = matchMedia('(prefers-reduced-motion: reduce)').matches, hover = false;
        function show(k) {
            i = (k + n) % n;
            slides.forEach(function (s, x) { s.classList.toggle('on', x === i); });
            dots.forEach(function (d, x) { d.classList.toggle('on', x === i); d.setAttribute('aria-current', x === i ? 'true' : 'false'); });
        }
        function run() { clearInterval(timer); if (!userPaused && !hover && !document.hidden) timer = setInterval(function () { show(i + 1); }, 4200); }
        function label() { box.classList.toggle('is-paused', userPaused); tg.setAttribute('aria-label', userPaused ? tg.dataset.play : tg.dataset.pause); }
        dots.forEach(function (d) { d.addEventListener('click', function () { show(+d.dataset.slideGo); run(); }); });
        tg.addEventListener('click', function () { userPaused = !userPaused; label(); run(); });
        box.addEventListener('mouseenter', function () { hover = true; run(); });
        box.addEventListener('mouseleave', function () { hover = false; run(); });
        box.addEventListener('focusin', function () { hover = true; run(); });
        box.addEventListener('focusout', function () { hover = false; run(); });
        document.addEventListener('visibilitychange', run);
        label(); show(0); run();
    });
})();
</script>
@endPushOnce
@break

@endswitch
