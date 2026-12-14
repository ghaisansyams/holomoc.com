@php
    use App\Support\Icon; use App\Support\Cms;
    $routeName = request()->route()?->getName();
    $pageType = $pageType ?? 'page';
    $phone = preg_replace('/[^0-9]/', '', $contact->phone_number ?? '62816712339');
    $accent = Cms::accentVars($brand['accent'] ?? '');
    $fontD = $brand['font_display'] ?? 'DM Sans'; $fontB = $brand['font_body'] ?? 'DM Sans';
    $suffix = $brand['seo']['title_suffix'] ?? 'Holomoc';
    $logoDark = Cms::img($brand['logo_dark'] ?? '', asset('revamp/holomoc-white.svg'));
    $logoLight = Cms::img($brand['logo_light'] ?? '', asset('revamp/holomoc-ink.svg'));
    $favicon = Cms::img($brand['favicon'] ?? '', asset('h.png'));
    $metaDesc = trim($__env->yieldContent('description')) ?: ($brand['seo']['description'] ?? '');
    $ogImage = trim($__env->yieldContent('og_image')) ?: Cms::img($brand['seo']['og_image'] ?? '', asset('img/holomoc-og.png'));
    $i18n = collect(['Removed from shortlist', 'Added to shortlist', 'Add to shortlist', 'In shortlist', 'Remove from shortlist', 'Standard configuration', 'Remove', 'Your shortlist is empty. Tap the + on any solution to collect it here, then request one quote for everything.', 'No solutions selected yet.', 'Tap + on a product to add it, or just describe your idea below.', 'and tap + to add some, or just describe your idea below.', 'Sending…', 'Send request', 'Could not send. Please try again.', 'Nothing found for', 'Try “kiosk”, “projection” or “AI”.', 'No exact match.', 'Tell us about your project', 'and we will shape one.', 'Solutions of interest'])->mapWithKeys(fn ($k) => [$k => __($k)])->all();
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-page="{{ $pageType }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Holomoc') | {{ $suffix }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if ($previewing)<meta name="robots" content="noindex">@endif
    <meta property="og:type" content="website"><meta property="og:site_name" content="{{ $suffix }}">
    <meta property="og:title" content="@yield('title', 'Holomoc') | {{ $suffix }}"><meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}"><meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ $favicon }}">
    <script>
        (function () {
            var r = document.documentElement, t = null;
            try { t = JSON.parse(localStorage.getItem('holomoc.theme')); } catch (e) {}
            if (t !== 'light' && t !== 'dark') t = matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            r.dataset.theme = t; r.classList.add('js');
            var rail = null;
            try { rail = JSON.parse(localStorage.getItem('holomoc.rail')); } catch (e) {}
            if (rail === null) rail = r.dataset.page === 'product';
            if (rail && innerWidth >= 1024) r.classList.add('is-rail');
        })();
    </script>
    @if (config('holomoc.auto_translate'))
    <script>
        /* Translation engine. Loads the translator at the top of the page, so the chosen language appears
           without a visible English flash: the page is held back for a moment and revealed once translated. */
        (function () {
            var r = document.documentElement, LANGS = '{{ implode(',', array_column(config('holomoc.languages'), 'code')) }}';
            var m = document.cookie.match(/(?:^|; )googtrans=([^;]*)/);
            var code = m ? (decodeURIComponent(m[1]).split('/')[2] || 'en') : 'en';
            var ready = false, started = false, queue = [], timer = null, hardStop = null, obs = null;

            function reveal() {
                clearTimeout(timer); clearTimeout(hardStop);
                if (obs) { obs.disconnect(); obs = null; }
                r.classList.remove('gt-wait');
            }
            function hold() {
                r.classList.add('gt-wait');
                clearTimeout(hardStop);
                hardStop = setTimeout(reveal, 3500);
                if (obs || !window.MutationObserver) return;
                obs = new MutationObserver(function (list) {
                    for (var i = 0; i < list.length; i++) {
                        var rec = list[i], hit = rec.type === 'characterData';
                        for (var j = 0; !hit && j < rec.addedNodes.length; j++) hit = rec.addedNodes[j].nodeName === 'FONT';
                        if (hit) { clearTimeout(timer); timer = setTimeout(reveal, 280); break; }
                    }
                });
                var attach = function () { obs && obs.observe(document.body, { childList: true, subtree: true, characterData: true }); };
                if (document.body) attach(); else document.addEventListener('DOMContentLoaded', attach);
            }
            function load(cb) {
                if (ready) { cb && cb(); return; }
                if (cb) queue.push(cb);
                if (started) return;
                started = true;
                window.googleTranslateElementInit = function () {
                    var go = function () {
                        new google.translate.TranslateElement({ pageLanguage: 'en', includedLanguages: LANGS, autoDisplay: false }, 'google_translate_element');
                        ready = true;
                        var q = queue; queue = [];
                        q.forEach(function (f) { f(); });
                    };
                    if (document.getElementById('google_translate_element')) go(); else document.addEventListener('DOMContentLoaded', go);
                };
                var s = document.createElement('script');
                s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
                s.async = true;
                s.onerror = reveal;
                document.head.appendChild(s);
            }
            /* switch language in place, no page reload; done(false) when the translator could not be reached */
            function apply(c, done) {
                hold();
                load(function () {
                    var tries = 0, iv = setInterval(function () {
                        var sel = document.querySelector('select.goog-te-combo');
                        if (sel) {
                            clearInterval(iv);
                            if (sel.value !== c) { sel.value = c; sel.dispatchEvent(new Event('change')); }
                            done && done(true);
                        } else if (++tries > 60) { clearInterval(iv); reveal(); done && done(false); }
                    }, 50);
                });
            }
            window.holoLang = { load: load, apply: apply, code: code };
            if (code !== 'en') { hold(); load(); }
        })();
    </script>
    <link rel="preconnect" href="https://translate.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://translate.google.com" crossorigin>
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @php $fontQ = $fontB === $fontD ? 'family=' . str_replace(' ', '+', $fontB) . ':opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700' : 'family=' . str_replace(' ', '+', $fontB) . ':wght@400;500;600&family=' . str_replace(' ', '+', $fontD) . ':wght@500;600;700'; @endphp
    <link href="https://fonts.googleapis.com/css2?{{ $fontQ }}&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('revamp/catalog.css') }}?v={{ filemtime(public_path('revamp/catalog.css')) }}">
    <link rel="stylesheet" href="{{ asset('revamp/blocks-ui.css') }}?v={{ filemtime(public_path('revamp/blocks-ui.css')) }}">
    @if ($accent || $fontD !== 'DM Sans' || $fontB !== 'DM Sans')
    <style>:root{ {{ $accent }} --font-display: '{{ $fontD }}', system-ui, sans-serif; --font-body: '{{ $fontB }}', system-ui, sans-serif; }
    @if ($accent)[data-theme='dark']{--accent-text: var(--acc-dark)} [data-theme='light']{--accent-text: var(--acc-light)} .btn-p,.nv.is-active,.chip[aria-pressed='true'],.chip.is-on,.badge-n{color: {{ Cms::onAccent($brand['accent']) }}}@endif</style>
    @endif
    @stack('head')
</head>
<body class="{{ $pageType === 'product' ? 'has-mbar' : '' }}">
<a class="skip" href="#main">{{ __('Skip to content') }}</a>
@if ($previewing)
<div class="pvbar" role="status"><span><b>Preview mode.</b> You are seeing unpublished drafts. Visitors do not.</span><a href="{{ route('cms-preview', ['mode' => 'off', 'to' => '/' . request()->path()]) }}">Exit preview</a><a href="{{ route('admin.dashboard') }}">Back to admin</a></div>
@endif
<div class="shell">
    {{-- ============ left navigation ============ --}}
    <aside class="side" id="side" aria-label="{{ __('Catalog navigation') }}">
        <div class="side-head">
            <a class="logo" href="{{ route('index') }}" aria-label="{{ __('Holomoc home') }}">
                <img class="only-dark" src="{{ $logoDark }}" alt="Holomoc" width="185" height="24">
                <img class="only-light" src="{{ $logoLight }}" alt="Holomoc" width="185" height="24">
                <img class="logo-mark" src="{{ $favicon }}" alt="Holomoc" width="28" height="28">
            </a>
            <div style="display:flex;gap:6px">
                <button class="iconbtn collapse-btn" id="collapseBtn" aria-label="{{ __('Collapse navigation') }}" aria-expanded="true" title="{{ __('Collapse navigation') }}">{{ Icon::svg('chevron', 18) }}</button>
                <button class="iconbtn" data-close-nav aria-label="{{ __('Close menu') }}" id="closeNav">{{ Icon::svg('x', 18) }}</button>
            </div>
        </div>

        <button class="side-find" data-open-search aria-label="{{ __('Search solutions') }}">
            {{ Icon::svg('search', 18) }}<span>{{ __('Search solutions') }}</span><kbd data-search-kbd>⌘S</kbd>
        </button>

        <nav aria-label="{{ __('Main') }}">
            <ul>@include('catalog.partials.navnodes', ['nodes' => auth()->check() ? collect($nav)->reject(fn ($n) => ($n['href'] ?? '') === route('login'))->all() : $nav])</ul>
        </nav>

        <div class="side-foot">
            <div class="foot-row">
                <button class="nv" data-theme-toggle aria-label="{{ __('Toggle light and dark mode') }}" title="{{ __('Toggle theme') }}">
                    <span class="only-dark">{{ Icon::svg('sun') }}</span><span class="only-light">{{ Icon::svg('moon') }}</span>
                    <span class="lbl"><span class="od-i">{{ __('Light mode') }}</span><span class="ol-i">{{ __('Dark mode') }}</span></span>
                </button>
            </div>
        </div>
    </aside>

    {{-- ============ main column ============ --}}
    <div class="col">
        <header class="topbar">
            <button class="iconbtn menu-btn" id="menuBtn" aria-label="{{ __('Open menu') }}" aria-expanded="false" aria-controls="side">{{ Icon::svg('menu', 20) }}</button>
            @hasSection('crumbs')<nav class="crumbs" aria-label="{{ __('Breadcrumb') }}">@yield('crumbs')</nav>@endif
            <div class="top-right">
                <button class="iconbtn" data-open-search aria-label="{{ __('Search') }}">{{ Icon::svg('search', 18) }}</button>
                <button class="iconbtn" data-theme-toggle aria-label="{{ __('Toggle light and dark mode') }}">
                    <span class="only-dark">{{ Icon::svg('sun', 18) }}</span><span class="only-light">{{ Icon::svg('moon', 18) }}</span>
                </button>
                <button class="iconbtn" data-open-drawer aria-label="{{ __('Open shortlist') }}">{{ Icon::svg('bag', 18) }}<span class="badge-n" data-shortlist-count hidden>0</span></button>
                @if (config('holomoc.auto_translate'))
                <div class="langsel notranslate" translate="no" data-langsel>
                    <button type="button" class="langsel-b" data-langsel-btn aria-haspopup="listbox" aria-expanded="false" aria-label="{{ __('Language') }}" title="{{ __('Language') }}">
                        <img class="fl" src="{{ asset('revamp/flags/gb.svg') }}" alt="" width="22" height="16" data-langsel-flag>
                        <span class="lc" data-langsel-code>EN</span>
                        <span class="chv">{{ Icon::svg('chevron', 14) }}</span>
                    </button>
                    <ul class="langsel-m" role="listbox" aria-label="{{ __('Language') }}" hidden>
                        @foreach (config('holomoc.languages') as $l)
                            <li role="presentation"><button type="button" role="option" lang="{{ $l['code'] }}" data-lang="{{ $l['code'] }}" data-flag="{{ asset('revamp/flags/' . $l['flag']) }}" data-short="{{ $l['short'] }}" aria-selected="{{ $l['code'] === 'en' ? 'true' : 'false' }}"><img class="fl" src="{{ asset('revamp/flags/' . $l['flag']) }}" alt="" width="22" height="16" loading="lazy"><span>{{ $l['name'] }}</span></button></li>
                        @endforeach
                    </ul>
                </div>
                <div id="google_translate_element" class="notranslate" hidden></div>
                @else
                <div class="lang" role="group" aria-label="{{ __('Language') }}">
                    @foreach (\App\Http\Middleware\SetLocale::LOCALES as $code => $name)
                        <a href="{{ route('lang', $code) }}" lang="{{ $code }}" hreflang="{{ $code }}" title="{{ $name }}" @if (app()->getLocale() === $code) aria-current="true" @endif>{{ strtoupper($code) }}</a>
                    @endforeach
                </div>
                @endif
                <a class="btn btn-p btn-s" href="{{ route('inquiry') }}">{{ __('Request a quote') }}</a>
                @include('catalog.partials.account')
            </div>
        </header>

        <main id="main">
            @yield('content')
        </main>

        <footer class="foot">
            <div class="wrap">
                @php
                    $links = collect($nav)->reject(fn ($n) => isset($n['heading']));
                    $solutions = $links->filter(fn ($n) => !empty($n['all']));
                    $others = $links->reject(fn ($n) => !empty($n['all']) || ($n['href'] ?? '') === route('login'));
                    $socialIcon = function (array $so) {
                        $hay = strtolower(($so['name'] ?? '') . ' ' . ($so['url'] ?? ''));
                        foreach (['instagram', 'youtube', 'tiktok', 'linkedin', 'facebook', 'whatsapp'] as $k) if (str_contains($hay, $k)) return $k;
                        return null;
                    };
                @endphp
                <div class="foot-g">
                    <div class="foot-brand">
                        <a class="logo" href="{{ route('index') }}">
                            <img class="only-dark" src="{{ $logoDark }}" alt="Holomoc" width="170" height="22">
                            <img class="only-light" src="{{ $logoLight }}" alt="Holomoc" width="170" height="22">
                        </a>
                        <p class="muted">{{ $brand['footer']['blurb'] ?? '' }}</p>
                    </div>
                    @if ($solutions->isNotEmpty())
                        <div>
                            <h5>{{ __('Solutions') }}</h5>
                            <ul>@foreach ($solutions as $n)<li><a href="{{ $n['href'] }}">{{ $n['label'] }}</a></li>@endforeach</ul>
                        </div>
                    @endif
                    @if ($others->isNotEmpty())
                        <div><h5>{{ __('Company') }}</h5><ul>@foreach ($others as $n)<li><a href="{{ $n['href'] }}">{{ $n['label'] }}</a></li>@endforeach</ul></div>
                    @endif
                    <div class="foot-contact">
                        <h5>{{ __('Contact') }}</h5>
                        <ul>
                            @if (!empty($contact->address))<li><span class="fi">{{ Icon::svg('pin', 18) }}</span><span>{{ $contact->address }}</span></li>@endif
                            @if (!empty($contact->email))<li><span class="fi">{{ Icon::svg('mail', 18) }}</span><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></li>@endif
                            @if (!empty($phone))<li><span class="fi">{{ Icon::svg('whatsapp', 18) }}</span><a href="https://wa.me/{{ $phone }}" rel="noopener">+{{ $phone }}</a></li>@endif
                        </ul>
                        @if (!empty($brand['socials']))
                            <ul class="soc" aria-label="{{ __('Social media') }}">
                                @foreach ($brand['socials'] as $so)
                                    @if (!empty($so['url']))
                                        @php $ic = $socialIcon($so); @endphp
                                        <li><a href="{{ $so['url'] }}" rel="noopener" target="_blank" aria-label="{{ $so['name'] ?: $so['url'] }}" title="{{ $so['name'] ?: $so['url'] }}">@if ($ic){{ Icon::svg($ic, 20) }}@else<span>{{ $so['name'] ?: $so['url'] }}</span>@endif</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
                <div class="foot-b"><span>&copy; {{ date('Y') }} Holomoc. {{ __('All rights reserved.') }}</span><span>{{ $brand['footer']['note'] ?? '' }}</span></div>
            </div>
        </footer>
    </div>
</div>

{{-- mobile sticky CTA on product pages --}}
@yield('mbar')

{{-- shortlist drawer --}}
<aside class="drawer" id="drawer" aria-label="{{ __('Shortlist') }}">
    <header><h2>{{ __('Your shortlist') }}</h2><button class="iconbtn" data-close-drawer aria-label="{{ __('Close shortlist') }}">{{ Icon::svg('x', 18) }}</button></header>
    <div class="list" id="drawerList"></div>
    <footer><a class="btn btn-p" id="drawerGo" href="{{ route('inquiry') }}">{{ __('Request one quote') }} {{ Icon::svg('arrow', 18) }}</a><p class="muted" style="font-size:12px;text-align:center">{{ __('Saved on this device only. No account needed.') }}</p></footer>
</aside>
<div class="scrim" id="scrim"></div>

{{-- search --}}
<dialog class="search" id="search" aria-label="{{ __('Search solutions') }}">
    <div class="s-in">{{ Icon::svg('search', 20) }}<input id="sq" type="search" placeholder="{{ __('Search solutions, e.g. kiosk, dome, AI agent') }}" autocomplete="off" aria-label="{{ __('Search') }}"><span class="kbd">esc</span></div>
    <div class="s-list" id="slist" role="listbox"></div>
    <div class="s-foot"><span>{{ __('↑ ↓ navigate') }}</span><span>{{ __('↵ open') }}</span><span data-search-hint>{{ __('/ or :key anywhere', ['key' => '⌘S']) }}</span></div>
</dialog>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>window.__SEARCH = @json($searchIndex);
window.__T = {!! \Illuminate\Support\Js::from($i18n) !!};</script>
@if (config('services.groq.key'))
    @include('catalog.partials.chat')
    <link rel="stylesheet" href="{{ asset('revamp/chat.css') }}?v={{ filemtime(public_path('revamp/chat.css')) }}">
    <script src="{{ asset('revamp/chat.js') }}?v={{ filemtime(public_path('revamp/chat.js')) }}" defer></script>
@endif
@stack('data')
<script src="{{ asset('revamp/catalog.js') }}?v={{ filemtime(public_path('revamp/catalog.js')) }}" defer></script>
<script src="{{ asset('revamp/cms.js') }}?v={{ filemtime(public_path('revamp/cms.js')) }}" defer></script>
</body>
</html>
