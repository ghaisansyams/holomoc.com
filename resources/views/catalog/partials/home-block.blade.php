@php
    use App\Support\Art; use App\Support\Icon; use Illuminate\Support\Str;
    $head = function () use ($b) {
        return view('catalog.partials.sec-head', ['b' => $b])->render();
    };
@endphp
@switch ($b['type'])

@case('pillars')
@if (!empty($b['items']))
<section class="sec" style="padding-block:0 clamp(40px,6vw,72px)"><div class="wrap">
    {!! $head() !!}
    <div class="grid g4 pillars">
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
<div style="border-block:1px solid var(--line)"><div class="wrap"><div class="stats" style="border:0">
    @foreach ($b['items'] as $s)
        <div class="stat rv"><b data-count="{{ $s['value'] }}" data-suffix="{{ $s['suffix'] ?? '' }}">{{ $s['value'] }}{{ $s['suffix'] ?? '' }}</b><span>{{ $s['label'] }}</span></div>
    @endforeach
</div></div></div>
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
            <a class="btn btn-g btn-s" href="{{ route('clients') }}">{{ __('See all clients') }} {{ Icon::svg('arrow', 16) }}</a>
        </div>
    </div>
    @php $logos = collect(config('holomoc.clients')); @endphp
    <div class="marq" aria-label="{{ __('Client logos') }}"><div class="marq-track">@foreach ($logos->take(15) as [$f, $n])<div class="logo-tile"><img src="{{ asset("revamp/clients/$f.png") }}" alt="{{ $n }}" loading="lazy" width="92" height="92"></div>@endforeach</div></div>
    <div class="marq rev" aria-hidden="true"><div class="marq-track">@foreach ($logos->skip(15) as [$f, $n])<div class="logo-tile"><img src="{{ asset("revamp/clients/$f.png") }}" alt="" loading="lazy" width="92" height="92"></div>@endforeach</div></div>
</section>
@break

@case('process')
<section class="sec" style="padding-top:0"><div class="wrap">
    {!! $head() !!}
    <ol class="proc">@foreach ($b['items'] as $st)<li class="rv"><i></i><h4>{{ $st['title'] }}</h4><p>{{ $st['text'] }}</p></li>@endforeach</ol>
</div></section>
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
<section class="sec" style="padding-top:0"><div class="wrap">
    <div class="band rv">
        @if ($b['eyebrow'])<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
        <h2 class="h-2" style="margin-top:14px">{{ $b['title'] }}</h2>
        @if ($b['text'])<p class="lede" style="margin-bottom:28px">{{ $b['text'] }}</p>@endif
        <div style="display:flex;gap:12px;flex-wrap:wrap">
            <a class="btn btn-p" href="{{ route('inquiry') }}">{{ __($b['button'] ?: 'Request a quote') }} {{ Icon::svg('arrow', 18) }}</a>
            <a class="btn btn-g" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone_number ?? '') }}" rel="noopener">{{ __('Chat on WhatsApp') }}</a>
        </div>
    </div>
</div></section>
@break

@endswitch
