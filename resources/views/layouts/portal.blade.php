@php
    use App\Support\Cms;
    $brand = Cms::doc('brand');
    $logoDark = Cms::img($brand['logo_dark'] ?? '', asset('revamp/holomoc-white.svg'));
    $logoLight = Cms::img($brand['logo_light'] ?? '', asset('revamp/holomoc-ink.svg'));
    $art = !empty($setting?->background_image) ? Storage::url($setting->background_image) : asset('revamp/hero/hero-showroom.jpg');
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Holomoc</title>
    <meta name="description" content="@yield('meta_description', 'Your Holomoc account.')">
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ Cms::img($brand['favicon'] ?? '', asset('h.png')) }}">
    <script>
        (function () {
            var t = null;
            try { t = JSON.parse(localStorage.getItem('holomoc.theme')); } catch (e) {}
            if (t !== 'light' && t !== 'dark') t = matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            document.documentElement.dataset.theme = t;
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('revamp/catalog.css') }}?v={{ @filemtime(public_path('revamp/catalog.css')) }}">
    <link rel="stylesheet" href="{{ asset('revamp/portal.css') }}?v={{ @filemtime(public_path('revamp/portal.css')) }}">
</head>
<body>
<div class="pt">
    <main class="pt-main">
        <header class="pt-top">
            <a href="{{ route('index') }}" class="pt-logo" aria-label="Holomoc home">
                <img src="{{ $logoDark }}" alt="Holomoc" class="only-dark">
                <img src="{{ $logoLight }}" alt="Holomoc" class="only-light">
            </a>
            <button type="button" class="pt-theme" id="ptTheme" aria-label="Switch light or dark mode">
                <span class="only-dark">Light mode</span><span class="only-light">Dark mode</span>
            </button>
        </header>

        <div class="pt-box">
            <h1>@yield('heading')</h1>
            <p class="pt-lead">@yield('lead')</p>

            @if (Session::get('success'))
                <div class="pt-note is-ok" role="status">{{ Session::get('success') }}</div>
            @endif
            @if (Session::get('error'))
                <div class="pt-note is-bad" role="alert">{{ Session::get('error') }}</div>
            @endif

            @yield('content')
        </div>

        <footer class="pt-foot"><a href="{{ route('index') }}">Back to website</a>@include('catalog.partials.powered')</footer>
    </main>

    <aside class="pt-art">
        <img src="{{ $art }}" alt="">
        <p>Immersive media integrator based in Jakarta, building since 2007.</p>
    </aside>
</div>
<script>
    document.getElementById('ptTheme').addEventListener('click', function () {
        var r = document.documentElement, next = r.dataset.theme === 'dark' ? 'light' : 'dark';
        r.dataset.theme = next;
        try { localStorage.setItem('holomoc.theme', JSON.stringify(next)); } catch (e) {}
    });
    document.querySelectorAll('.pt-eye').forEach(function (b) {
        b.addEventListener('click', function () {
            var input = document.getElementById(b.getAttribute('aria-controls'));
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            b.textContent = show ? 'Hide' : 'Show';
        });
    });
    document.querySelectorAll('input[data-digits]').forEach(function (i) {
        i.addEventListener('input', function () { i.value = i.value.replace(/[^0-9]/g, ''); });
    });
    document.querySelectorAll('.pt form').forEach(function (f) {
        f.addEventListener('submit', function () {
            var b = f.querySelector('button[type=submit]');
            b.disabled = true;
            b.textContent = 'Please wait';
        });
    });
    addEventListener('pageshow', function (e) { if (e.persisted) location.reload(); });
</script>
</body>
</html>
