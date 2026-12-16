<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">

    @if (Route::is('admin.*'))
    <script>
      (function () {
        var t = 'dark';
        try { t = localStorage.getItem('holomoc.theme') || 'dark'; } catch (e) {}
        if (t !== 'light') t = 'dark';
        var d = document.documentElement;
        d.setAttribute('data-theme', t);
        d.setAttribute('data-bs-theme', t);
        try { localStorage.setItem('theme', t); } catch (e) {}
      })();
    </script>
    @else
    <script>
      document.documentElement.setAttribute('data-theme', 'dark');
      localStorage.setItem('theme', 'dark');
    </script>
    @endif

    @production
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endproduction
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1e1e2d">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <script src="{{ asset('vendor/mazer/dist/assets/static/js/initTheme.js') }}"></script>

    <title>@yield('title', 'Immersive Media Intergrator') | {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', Str::limit($setting->description_summary, 155))">
    <meta name="robots" content="index, follow, noai, noimageai">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="keywords" content="@yield('meta_keywords', $metaKeywords)">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', config('app.name')) | {{ config('app.name') }}">
    <meta property="og:description" content="@yield('meta_description', Str::limit($setting->description_summary, 155))">
    <meta property="og:image" content="@yield('og_image', 'https://holomoc.com/img/holomoc-og.png')">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('app.name')) | {{ config('app.name') }}">
    <meta name="twitter:description" content="@yield('meta_description', Str::limit($setting->description_summary, 155))">
    <meta name="twitter:image" content="@yield('og_image', 'https://holomoc.com/img/holomoc-og.png')">

    <link rel="icon" type="image/png" sizes="16x16" href="https://holomoc.com/img/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://holomoc.com/img/favicon-32x32.png">

    <link rel="icon" type="image/png" sizes="48x48" href="https://holomoc.com/img/favicon-48x48.png">

    <link rel="icon" href="https://holomoc.com/img/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="https://holomoc.com/img/favicon.ico" type="image/x-icon">

    <link rel="apple-touch-icon" sizes="180x180" href="https://holomoc.com/img/apple-touch-icon.png">

    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/table-datatable-jquery.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/extensions/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/app-dark.css') }}">
    @if (Route::is('admin.*'))
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fotorama/4.6.4/fotorama.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.6/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    {{-- Google Translate hidden widget --}}
    <div id="google_translate_element" style="display:none;"></div>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    @stack('style')
    <style>
        * {
            font-family: "Inter", sans-serif !important;
        }

        @supports (height: 100dvh) {
            #sidebar .sidebar-wrapper {
                height: 100dvh;
            }
        }

        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        #sidebar .sidebar-wrapper {
            height: 100%;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: env(safe-area-inset-bottom);
        }

        @media (min-width: 1200px) {
            #sidebar {
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                position: fixed;
                z-index: 10;
            }
            
            #sidebar .sidebar-wrapper {
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                overflow-x: hidden;
            }
            
            #sidebar .sidebar-wrapper.active {
                width: 350px;
            }
            
            #sidebar .sidebar-wrapper.mini {
                width: 80px;
            }
            
            #sidebar .sidebar-wrapper.mini {
                padding: 0;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-header {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-toggle-item {
                display: block !important;
            }
            
            #sidebar .sidebar-wrapper.active:not(.mini) .sidebar-toggle-item {
                display: none !important;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-menu {
                padding: 0.75rem 0;
                margin: 0;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-menu .menu {
                padding: 0;
                margin: 0;
                list-style: none;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item {
                margin: 0.35rem 0;
                padding: 0 1rem;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link .sidebar-content span {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link .badge {
                display: none;
            }

            #sidebar .sidebar-wrapper.mini .sidebar-link a.section-title {
                display: none !important;
            }

            #sidebar .sidebar-wrapper.mini .has-sub .sidebar-link {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                margin: 0 auto;
                border-radius: 0.5rem;
                position: relative;
                width: 48px;
                height: 48px;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                margin: 0 auto;
                border-radius: 0.5rem;
                position: relative;
                width: 48px;
                height: 48px;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link i {
                margin: 0;
                font-size: 1.4rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-title {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .has-sub .sidebar-link::after {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .submenu {
                height: 0 !important;
                overflow: hidden !important;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item a {
                text-align: center;
            }
            
            #main {
                transition: margin-left 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            body:has(#sidebar .sidebar-wrapper.mini) #main {
                margin-left: 80px !important;
            }
            
            body:has(#sidebar .sidebar-wrapper.active:not(.mini)) #main {
                margin-left: 350px !important;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link {
                background: #435ebe;
                color: white;
                width: 48px;
                height: 48px;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link i {
                color: white;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link:hover {
                background: rgba(67, 94, 190, 0.1);
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link:hover {
                background: #364a99;
            }

            #sidebar .sidebar-wrapper.mini .sidebar-link span:not(.sidebar-content):not(.badge) {
                display: none;
            }

            #sidebar .sidebar-wrapper.mini .sidebar-link > span:not(.sidebar-content):not(.badge) {
                display: none;
            }

            #sidebar .sidebar-wrapper.mini .sidebar-content {
                display: flex !important;
            }

            #sidebar .sidebar-wrapper.mini .sidebar-content > span {
                display: none;
            }
        }

        @media (max-width: 1199px) {
            #sidebar {
                pointer-events: none;
            }

            #sidebar .sidebar-wrapper {
                pointer-events: auto;
                width: 100%;
            }

            html[data-bs-theme=dark] #sidebar .sidebar-wrapper {
                left: -100%;
            }

            body.sidebar-open {
                overflow: hidden;
            }
        }

        .sidebar-link.has-badge {
            justify-content: space-between;
        }

        .sidebar-link .badge {
            margin-left: auto;
        }

        .sidebar-link .sidebar-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-item.active .sidebar-link .badge.bg-danger {
            background-color: #ffffff !important;
            color: #435ebe !important;
        }

        .sidebar-item.active .sidebar-link .badge {
            background-color: rgba(255, 255, 255, 0.2) !important;
            color: #ffffff !important;
        }

        #sidebar .sidebar-wrapper.mini .sidebar-link.has-badge::after {
            content: '';
            position: absolute;
            top: 5px;
            right: 5px;
            width: 10px;
            height: 10px;
            background-color: #dc3545;
            border-radius: 50%;
        }

        #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link.has-badge::after {
            border-color: #435ebe;
        }

        .image-1x1 {
            width: 100%;
            height: 200px;
            overflow: hidden;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }

        .image-1x1 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tox {
            z-index: 2000 !important;
        }

        .dropzone .dz-image {
            width: 100%;
            height: 100%;
            border-radius: 8px;
            overflow: hidden;
        }

        .dropzone .dz-image img {
            width: 100%;
            height: 100%;
            object-fit: cover !important;
        }

        ::placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        ::-webkit-input-placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        :-ms-input-placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        ::-ms-input-placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        .bg-success {
            background-color: #2dd4bf !important;
        }

        .btn-success {
            background-color: #2dd4bf !important;
            border-color: #2dd4bf !important;
            color: #fff !important;
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: #3fe0d3 !important;
            border-color: #3fe0d3 !important;
            color: #fff !important;
        }

        .text-success {
            color: #2dd4bf !important;
        }

        .sidebar-header img {
            width: 150px !important;
            height: auto !important;
        }

        .partnership-slider {
            margin: 3rem 0;
        }

        .partnership-slider .slick-slide {
            padding: 15px;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        .partnership-slider .slick-slide > div {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .partnership-slider a,
        .partnership-slider > div > div {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        .partnership-slider img {
            max-width: 130px;
            max-height: 70px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .partnership-slider img:hover {
            transform: scale(1.05);
        }

        .hero-section {
            position: relative;
            margin-bottom: 0 !important;
            padding-bottom: 100px !important;
        }

        #more {
            position: relative;
            z-index: 100;
            margin-top: -140px !important;
            margin-bottom: 50px !important;
        }

        #more .card {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: none;
        }

        html {
            scroll-behavior: smooth;
        }

        .logo img {
            width: 120px !important;
        }

        .card-text {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .card-text img {
            max-width: 100% !important;
            height: auto !important;
            display: block;
        }

        .card-text table {
            border-collapse: collapse !important;
            width: 100% !important;
            border: 1px solid #dee2e6 !important;
            margin: 15px 0;
        }

        .card-text table td,
        .card-text table th {
            border: 1px solid #dee2e6 !important;
            padding: 12px !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            white-space: normal !important;
        }

        .card-text table th {
            font-weight: bold;
            background-color: #f8f9fa;
        }

        @media (max-width: 768px) {
            .card-text table {
                display: block;
                overflow-x: auto;
                font-size: 13px;
            }

            .card-text table td,
            .card-text table th {
                padding: 8px !important;
                min-width: 120px;
            }
        }

        .card-text iframe,
        .card-text video {
            max-width: 100%;
            height: auto;
        }

        .card-text pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            background: #f5f5f5;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }

        .tinymce-content p {
            margin-bottom: 1em;
        }

        .tinymce-content ul,
        .tinymce-content ol {
            margin-left: 20px;
            margin-bottom: 1em;
        }

        .select2-results__options {
            padding-left: 0px !important;
            margin-bottom: 0px !important;
        }

        .select2-container {
            z-index: 999999999 !important;
        }

        .section-title {
            cursor: pointer;
            color: inherit !important;
        }

        .section-title:hover {
            color: #ffffff !important;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            width: 100%;
            color: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .sidebar-link i {
            font-size: 1.1rem;
        }
        .sidebar-link span {
            margin-left: 0px !important;
        }

        .sidebar-item:hover > .sidebar-link {
            border-radius: 0.5rem;
        }

        .sidebar-item.active > .sidebar-link {
            color: #ffffff !important;
        }

        .sidebar-item.active > .sidebar-link i {
            color: #ffffff !important;
        }

        .footer-icon-img {
            width: 1.2rem;
            height: 1.2rem;
            object-fit: contain;
            opacity: 0.6;
        }
        
        .sidebar-icon-img {
            width: 1.3rem;
            height: 1.3rem;
            object-fit: contain;
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }

        #sidebar .sidebar-wrapper.mini .sidebar-icon-img {
            width: 1.5rem;
            height: 1.5rem;
            opacity: 0.6;
        }

        .sidebar-item:hover .sidebar-icon-img {
            opacity: 0.8;
        }

        .sidebar-item.active .sidebar-icon-img {
            opacity: 1;
            filter: brightness(0) invert(1);
        }

        #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-icon-img {
            opacity: 1;
            filter: brightness(0) invert(1);
        }

        .sidebar-icon-img {
            width: 1.3rem;
            height: 1.3rem;
            object-fit: contain;
            opacity: 0.6;
            transition: opacity 0.3s ease;
            cursor: pointer;
        }

        #sidebar .sidebar-wrapper.mini .sidebar-icon-img {
            width: 1.5rem;
            height: 1.5rem;
            opacity: 0.6;
            cursor: pointer;
        }

        .floating-action-btn {
            position: fixed;
            bottom: 60px;
            right: 0;
            transform: translateY(50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 9999;
            text-decoration: none;
            padding: 20px;
            gap: 5px;
            transition: transform 0.2s ease;
        }

        .floating-action-btn:hover {
            transform: translateY(50%) scale(1.1);
        }

        .floating-action-btn .icon-box {
            width: 50px;
            height: 50px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .floating-action-btn .text {
            color: #25D366;
            font-size: 10px;
            word-wrap: break-word;
            max-width: 50px;
            font-weight: 700;
            text-align: center;
        }
        

        .sketchfab-container {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
        }

        .sketchfab-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100% !important;
            height: 100% !important;
        }

        .footer-item {
          display: flex;
          gap: 12px;
          align-items: flex-start;

          font-size: 0.875rem;
          line-height: 1.6;
          color: #adb5bd;
        }

        .footer-item i {
          font-size: 1rem;
          line-height: 1;
        }

        .footer-item i::before {
          position: relative;
          top: 2px;
        }

        /* Loading Page Styles */
        #loading-page {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #1e1e2d;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #loading-page.hidden {
            opacity: 0;
            visibility: hidden;
        }

        #loading-page .loading-content {
            text-align: center;
        }

        #loading-page .loading-logo {
            width: 250px;
            height: auto;
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        /* Hide Google Translate banner & toolbar */
        .goog-te-banner-frame,
        .skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }


        /* iOS zooms into any field under 16px when it is tapped */
        @media (max-width: 767px) {
            input:not([type=checkbox]):not([type=radio]):not([type=range]):not([type=color]),
            select,
            textarea {
                font-size: 16px !important;
            }
        }
    </style>
    @if (Route::is('admin.*'))
    <link rel="stylesheet" href="{{ asset('revamp/admin.css') }}?v={{ @filemtime(public_path('revamp/admin.css')) }}">
    @endif
</head>
<body class="theme-dark">
    <div id="loading-page">
        <div class="loading-content">
            <img 
                src="{{ asset('holomoc.svg') }}" 
                alt="Holomoc"
                class="loading-logo"
            >
        </div>
    </div>

    @yield('button')
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="{{ route('index') }}"><img src="{{ asset('holomoc.png') }}" alt="" srcset=""></a>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <select id="language-select" class="form-select form-select-sm notranslate" translate="no">
                                <option value="en">en EN</option>
                                <option value="id">id ID</option>
                                <option value="zh-CN">zh 中文</option>
                                <option value="ja">ja 日本語</option>
                                <option value="ko">ko 한국어</option>
                                <option value="ar">ar عربي</option>
                                <option value="fr">fr FR</option>
                                <option value="de">de DE</option>
                                <option value="es">es ES</option>
                                <option value="ru">ru РУ</option>
                            </select>
                            @if (Route::is('admin.*'))
                            <button type="button" class="a-theme" id="aTheme" aria-label="Toggle light and dark mode" title="Toggle light and dark mode">
                                <i class="bi bi-sun-fill a-sun"></i><i class="bi bi-moon-stars-fill a-moon"></i>
                            </button>
                            @endif
                            <a href="#" class="burger-btn d-block">
                                <i class="bi bi-justify fs-3"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-item sidebar-toggle-item" style="display: none;">
                            <a href="#" class='sidebar-link burger-btn-menu'>
                                <i class="bi bi-justify fs-3"></i>
                            </a>
                        </li>
                        @yield('sidebar')
                    </ul>
                </div>
            </div>
        </div>
        @yield('main')
    </div>
    @yield('modal')
    <script src="{{ asset('vendor/mazer/dist/assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/compiled/js/app.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/extensions/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('vendor/loadingoverlay.min.js') }}"></script>
    <script src="{{ asset('js/tinymce.js') }}"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.bootstrap4.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fotorama/4.6.4/fotorama.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script src="{{ config('services.tinymce.key') ? 'https://cdn.tiny.cloud/1/' . config('services.tinymce.key') . '/tinymce/6/tinymce.min.js' : 'https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js' }}" referrerpolicy="origin"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @stack('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loadingPage = document.getElementById('loading-page');
            loadingPage.classList.add('hidden');
        });
        // Fallback: paksa hide setelah 3 detik jika DOMContentLoaded tidak trigger
        setTimeout(function() {
            const loadingPage = document.getElementById('loading-page');
            if (loadingPage) loadingPage.classList.add('hidden');
        }, 3000);

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.section-title').forEach(span => {
                span.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const url = this.dataset.url;

                    if (url) {
                        window.location.href = url;
                    }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.sidebar-icon-img').forEach(icon => {
                icon.addEventListener('click', function (e) {
                    const sidebarWrapper = document.querySelector('.sidebar-wrapper');
                    
                    if (sidebarWrapper && sidebarWrapper.classList.contains('mini')) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        const url = this.dataset.url;
                        
                        if (url) {
                            window.location.href = url;
                        }
                    }
                });
            });
        });

        function initSelect2(modalSelector) {
            const modal = $(modalSelector);

            modal.find('.select2').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    return;
                }

                $(this).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    dropdownParent: modal,
                    placeholder: 'Select',
                    allowClear: true
                });
            });
        }

        $('#createModal').on('shown.bs.modal', function () {
            initSelect2('#createModal');
        });

        $('#editModal').on('shown.bs.modal', function () {
            initSelect2('#editModal');
        });

        $('#createModal, #editModal').on('hidden.bs.modal', function () {
            $(this).find('.select2').val(null).trigger('change');
        });
        
        $(document).ready(function () {
            $('.number').on('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });

        document.addEventListener('focusin', function(e) {
            if (
                e.target.closest('.tox') || 
                e.target.closest('.tox-dialog')
            ) {
                e.stopImmediatePropagation();
            }
        });

        function fixSubmenuHeight() {
            document.querySelectorAll('.sidebar-item.has-sub.active .submenu').forEach(submenu => {
                submenu.style.height = submenu.scrollHeight + 'px';
            });
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const burgerButtons = document.querySelectorAll('.burger-btn, .burger-btn-menu');
            const sidebarWrapper = document.querySelector('.sidebar-wrapper');
            const toggleItem = document.querySelector('.sidebar-toggle-item');
            
            if (window.innerWidth >= 1200 && sidebarWrapper) {
                sidebarWrapper.classList.add('active');
                sidebarWrapper.classList.remove('mini');
            }
            
            function updateToggleButton() {
                if (toggleItem && window.innerWidth >= 1200) {
                    if (sidebarWrapper.classList.contains('mini')) {
                        toggleItem.style.display = 'block';
                    } else {
                        toggleItem.style.display = 'none';
                    }
                }
            }
            
            function toggleSidebar() {
                if (window.innerWidth >= 1200) {
                    if (sidebarWrapper) {
                        const isExpanded =
                            sidebarWrapper.classList.contains('active') &&
                            !sidebarWrapper.classList.contains('mini');

                        if (isExpanded) {
                            sidebarWrapper.classList.remove('active');
                            sidebarWrapper.classList.add('mini');
                        } else {
                            sidebarWrapper.classList.add('active');
                            sidebarWrapper.classList.remove('mini');

                            setTimeout(() => {
                                fixSubmenuHeight();
                            }, 50);
                        }

                        updateToggleButton();
                    }
                } else {
                    if (sidebarWrapper) {
                        sidebarWrapper.classList.toggle('active');
                        document.body.classList.toggle('sidebar-open'); // 👈 TAMBAH INI
                    }
                }
            }
            
            burgerButtons.forEach(function(burgerBtn) {
                burgerBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    toggleSidebar();
                });
            });
            
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    document.body.classList.remove('sidebar-open');

                    if (window.innerWidth >= 1200) {
                        if (sidebarWrapper && sidebarWrapper.classList.contains('mini')) {
                        } else {
                            sidebarWrapper.classList.add('active');
                            sidebarWrapper.classList.remove('mini');
                        }
                    } else {
                        sidebarWrapper.classList.remove('mini');
                        if (toggleItem) toggleItem.style.display = 'none';
                    }
                    updateToggleButton();
                }, 250);
            });
            
            const SIDEBAR_STATE_KEY = 'sidebar_mini_state';
            
            const savedState = localStorage.getItem(SIDEBAR_STATE_KEY);
            if (savedState === 'mini' && window.innerWidth >= 1200) {
                sidebarWrapper.classList.remove('active');
                sidebarWrapper.classList.add('mini');
            }
            
            updateToggleButton();
            
            burgerButtons.forEach(function(burgerBtn) {
                burgerBtn.addEventListener('click', function() {
                    setTimeout(function() {
                        if (window.innerWidth >= 1200) {
                            const isMini = sidebarWrapper.classList.contains('mini');
                            localStorage.setItem(SIDEBAR_STATE_KEY, isMini ? 'mini' : 'expanded');
                        }
                    }, 100);
                });
            });
        });

        $(document).on('click', '.logout', function (e) {
            e.preventDefault();

            let url = $(this).attr('href');

            Swal.fire({
                title: 'Are you sure?',
                text: 'Are you sure you want to log out?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });

        function formatIcon (icon) {
            if (!icon.id) {
                return icon.text;
            }

            return $(
                `<span>
                    <i class="${icon.id}" style="margin-right:5px"></i>
                    ${icon.text}
                </span>`
            );
        }

        function initSelectIcon(modal) {
            modal.find('.select-icon').select2({
                theme: 'bootstrap-5',
                width: '100%',
                dropdownParent: modal,
                templateResult: formatIcon,
                templateSelection: formatIcon,
                escapeMarkup: markup => markup
            });
        }

        $('#createModal').on('shown.bs.modal', function () {
            initSelectIcon($(this));
        });

        $('#editModal').on('shown.bs.modal', function () {
            initSelectIcon($(this));
        });

        $('#createModal, #editModal').on('hidden.bs.modal', function () {
            $(this).find('.select-icon').select2('destroy');
        });

        /* ── Google Translate language switcher ── */
        (function () {
            const LANG_KEY = 'site_language';
            const select = document.getElementById('language-select');

            const saved = localStorage.getItem(LANG_KEY) || 'en';
            select.value = saved;

            function setCookies(val) {
                document.cookie = 'googtrans=' + val + '; path=/';
                document.cookie = 'googtrans=' + val + '; path=/; domain=' + location.hostname;
            }

            function clearCookies() {
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=' + location.hostname + ';';
            }

            // Apply saved language after Google widget loads
            window.addEventListener('load', function () {
                if (saved === 'en') {
                    clearCookies();
                    return;
                }
                setCookies('/en/' + saved);
                const tryApply = setInterval(function () {
                    const combo = document.querySelector('.goog-te-combo');
                    if (combo) {
                        clearInterval(tryApply);
                        combo.value = saved;
                        combo.dispatchEvent(new Event('change'));
                    }
                }, 200);
            });

            // On user change
            select.addEventListener('change', function () {
                const lang = this.value;
                localStorage.setItem(LANG_KEY, lang);

                if (lang === 'en') {
                    clearCookies();
                    // Force reload tanpa cookie agar kembali ke bahasa asli
                    location.reload();
                    return;
                }

                setCookies('/en/' + lang);
                location.reload();
            });
        })();
    </script>
    @if (Route::is('admin.*'))
    <script>
      (function () {
        var b = document.getElementById('aTheme');
        if (!b) return;
        b.addEventListener('click', function () {
          var next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
          document.documentElement.setAttribute('data-theme', next);
          document.documentElement.setAttribute('data-bs-theme', next);
          try { localStorage.setItem('holomoc.theme', next); localStorage.setItem('theme', next); } catch (e) {}
        });
      })();
    </script>
    @endif
</body>
</html>